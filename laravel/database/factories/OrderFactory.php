<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Packages\Customer\Models\Customer;
use App\Packages\Order\Enums\OrderStatus;
use App\Packages\Order\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для модели заказа.
 *
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Класс модели, создаваемый фабрикой.
     *
     * @var class-string<Order>
     */
    protected $model = Order::class;

    /**
     * Определение состояния модели по умолчанию.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id'  => Customer::factory(),
            'status'       => OrderStatus::New,
            'total_amount' => 0,
            'confirmed_at' => null,
            'shipped_at'   => null,
        ];
    }
}
