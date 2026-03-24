<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Packages\Customer\Models\Customer;
use App\Packages\Order\Enums\OrderStatus;
use App\Packages\Order\Models\Order;
use App\Packages\Order\Models\OrderItem;
use App\Packages\Product\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature-тесты API заказов.
 */
class OrderTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------------------------
    // Создание заказа
    // ---------------------------------------------------------------------------

    /**
     * Тест: успешное создание заказа уменьшает stock и возвращает 201 с корректной структурой.
     */
    public function test_store_creates_order_decrements_stock_and_returns_201(): void
    {
        $product  = Product::factory()->create([
            'price'          => '500.00',
            'stock_quantity' => 10,
        ]);
        $customer = Customer::factory()->create();

        $response = $this->postJson('/api/v1/orders', [
            'customer_id' => $customer->id,
            'items'       => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ], ['Accept' => 'application/json']);

        $response->assertStatus(201);

        $response->assertJsonStructure([
            'data' => [
                'id',
                'status',
                'total_amount',
                'confirmed_at',
                'shipped_at',
                'created_at',
                'customer' => ['id', 'name', 'email', 'phone'],
                'items' => [
                    '*' => ['id', 'product_id', 'product_name', 'quantity', 'unit_price', 'total_price'],
                ],
            ],
        ]);

        // Статус нового заказа — new
        $response->assertJsonPath('data.status', OrderStatus::New->value);

        // Сумма заказа = 500 * 3 = 1500
        $response->assertJsonPath('data.total_amount', '1500.00');

        // Stock уменьшился с 10 до 7
        $this->assertDatabaseHas('products', [
            'id'             => $product->id,
            'stock_quantity' => 7,
        ]);

        // Заказ существует в базе
        $this->assertDatabaseHas('orders', [
            'customer_id'  => $customer->id,
            'status'       => OrderStatus::New->value,
            'total_amount' => '1500.00',
        ]);
    }

    /**
     * Тест: создание заказа при недостаточном stock возвращает 422, stock не изменился.
     */
    public function test_store_returns_422_when_insufficient_stock(): void
    {
        $product  = Product::factory()->create([
            'price'          => '1000.00',
            'stock_quantity' => 1,
        ]);
        $customer = Customer::factory()->create();

        $response = $this->postJson('/api/v1/orders', [
            'customer_id' => $customer->id,
            'items'       => [
                ['product_id' => $product->id, 'quantity' => 100],
            ],
        ], ['Accept' => 'application/json']);

        $response->assertStatus(422);

        $response->assertJsonStructure(['message']);

        // Stock не изменился
        $this->assertDatabaseHas('products', [
            'id'             => $product->id,
            'stock_quantity' => 1,
        ]);
    }

    // ---------------------------------------------------------------------------
    // Смена статуса заказа
    // ---------------------------------------------------------------------------

    /**
     * Тест: допустимый переход статуса new→confirmed возвращает 200 и новый статус.
     */
    public function test_update_status_transitions_new_to_confirmed(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::New]);

        $product = Product::factory()->create();
        OrderItem::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);

        $response = $this->patchJson(
            "/api/v1/orders/{$order->id}/status",
            ['status' => OrderStatus::Confirmed->value],
            ['Accept' => 'application/json'],
        );

        $response->assertStatus(200);
        $response->assertJsonPath('data.status', OrderStatus::Confirmed->value);

        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => OrderStatus::Confirmed->value,
        ]);
    }

    /**
     * Тест: недопустимый переход статуса new→shipped возвращает 422.
     */
    public function test_update_status_returns_422_for_invalid_transition(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::New]);

        $product = Product::factory()->create();
        OrderItem::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);

        $response = $this->patchJson(
            "/api/v1/orders/{$order->id}/status",
            ['status' => OrderStatus::Shipped->value],
            ['Accept' => 'application/json'],
        );

        $response->assertStatus(422);
        $response->assertJsonStructure(['message']);

        // Статус не изменился
        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => OrderStatus::New->value,
        ]);
    }

    // ---------------------------------------------------------------------------
    // Список заказов с фильтрами
    // ---------------------------------------------------------------------------

    /**
     * Тест: фильтрация списка заказов по статусу возвращает только совпадающие заказы.
     */
    public function test_index_filters_orders_by_status(): void
    {
        Order::factory()->count(2)->create(['status' => OrderStatus::New]);
        Order::factory()->count(3)->create(['status' => OrderStatus::Confirmed]);

        $response = $this->getJson(
            '/api/v1/orders?status=' . OrderStatus::Confirmed->value,
            ['Accept' => 'application/json'],
        );

        $response->assertStatus(200);

        // Должно быть ровно 3 записи в текущей странице
        $this->assertCount(3, $response->json('data'));

        // Все возвращённые заказы имеют статус confirmed
        foreach ($response->json('data') as $order) {
            $this->assertSame(OrderStatus::Confirmed->value, $order['status']);
        }
    }

    /**
     * Тест: фильтрация списка заказов по customer_id возвращает только заказы нужного клиента.
     */
    public function test_index_filters_orders_by_customer_id(): void
    {
        $targetCustomer = Customer::factory()->create();
        $otherCustomer  = Customer::factory()->create();

        Order::factory()->count(2)->create(['customer_id' => $targetCustomer->id]);
        Order::factory()->count(4)->create(['customer_id' => $otherCustomer->id]);

        $response = $this->getJson(
            "/api/v1/orders?customer_id={$targetCustomer->id}",
            ['Accept' => 'application/json'],
        );

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data'));

        foreach ($response->json('data') as $order) {
            $this->assertSame($targetCustomer->id, $order['customer']['id'] ?? null);
        }
    }

    // ---------------------------------------------------------------------------
    // Детали заказа
    // ---------------------------------------------------------------------------

    /**
     * Тест: GET /api/v1/orders/{id} возвращает корректную структуру заказа.
     */
    public function test_show_returns_order_with_correct_structure(): void
    {
        $order = Order::factory()->create();

        $product = Product::factory()->create();
        OrderItem::factory()->create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
        ]);

        $response = $this->getJson(
            "/api/v1/orders/{$order->id}",
            ['Accept' => 'application/json'],
        );

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'data' => [
                'id',
                'status',
                'total_amount',
                'confirmed_at',
                'shipped_at',
                'created_at',
                'customer' => ['id', 'name', 'email', 'phone'],
                'items' => [
                    '*' => ['id', 'product_id', 'product_name', 'quantity', 'unit_price', 'total_price'],
                ],
            ],
        ]);

        $response->assertJsonPath('data.id', $order->id);
    }

    /**
     * Тест: GET /api/v1/orders/{id} возвращает 404 для несуществующего заказа.
     */
    public function test_show_returns_404_for_nonexistent_order(): void
    {
        $response = $this->getJson(
            '/api/v1/orders/999999',
            ['Accept' => 'application/json'],
        );

        $response->assertStatus(404);
        $response->assertJsonStructure(['message']);
    }
}
