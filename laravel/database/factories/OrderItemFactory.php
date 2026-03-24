<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Packages\Order\Models\Order;
use App\Packages\Order\Models\OrderItem;
use App\Packages\Product\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для модели позиции заказа.
 *
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Класс модели, создаваемый фабрикой.
     *
     * @var class-string<OrderItem>
     */
    protected $model = OrderItem::class;

    /**
     * Определение состояния модели по умолчанию.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity  = fake()->numberBetween(1, 5);
        $unitPrice = fake()->randomFloat(2, 500, 50000);

        return [
            'order_id'    => Order::factory(),
            'product_id'  => Product::factory(),
            'quantity'    => $quantity,
            'unit_price'  => $unitPrice,
            'total_price' => round($quantity * $unitPrice, 2),
        ];
    }
}
