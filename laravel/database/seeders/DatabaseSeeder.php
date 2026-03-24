<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use App\Packages\Customer\Models\Customer;
use App\Packages\Order\Enums\OrderStatus;
use App\Packages\Order\Models\Order;
use App\Packages\Order\Models\OrderItem;
use App\Packages\Product\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Основной сидер базы данных.
 *
 * Наполняет БД тестовыми данными:
 * - ~20 товаров в 5 категориях (русские названия)
 * - 5 клиентов (русская локаль)
 * - 10 заказов с 1-4 позициями, с корректно рассчитанной суммой
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Распределение товаров по категориям.
     *
     * @var array<string, int>
     */
    private array $categoryDistribution = [
        'Двигатель' => 5,
        'Тормоза'   => 4,
        'Подвеска'  => 4,
        'Электрика' => 4,
        'Фильтры'   => 3,
    ];

    /**
     * Заполнение базы данных тестовыми данными.
     */
    public function run(): void
    {
        User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->seedProducts();
        $this->seedCustomersAndOrders();
    }

    /**
     * Создание ~20 товаров, распределённых по категориям.
     */
    private function seedProducts(): void
    {
        foreach ($this->categoryDistribution as $category => $count) {
            Product::factory($count)->create(['category' => $category]);
        }
    }

    /**
     * Создание 5 клиентов и 10 заказов с 1-4 позициями.
     */
    private function seedCustomersAndOrders(): void
    {
        $customers = Customer::factory(5)->create();
        $products  = Product::all();

        for ($i = 0; $i < 10; $i++) {
            /** @var Customer $customer */
            $customer = $customers->random();

            /** @var Order $order */
            $order = Order::factory()->create([
                'customer_id'  => $customer->id,
                'status'       => OrderStatus::New,
                'total_amount' => 0,
            ]);

            $itemCount        = random_int(1, 4);
            $totalAmount      = 0.0;
            $selectedProducts = $products->random(min($itemCount, $products->count()));

            foreach ($selectedProducts as $product) {
                $quantity   = random_int(1, 5);
                $unitPrice  = (float) $product->price;
                $totalPrice = round($quantity * $unitPrice, 2);
                $totalAmount += $totalPrice;

                OrderItem::factory()->create([
                    'order_id'    => $order->id,
                    'product_id'  => $product->id,
                    'quantity'    => $quantity,
                    'unit_price'  => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
            }

            $order->update(['total_amount' => round($totalAmount, 2)]);
        }
    }
}
