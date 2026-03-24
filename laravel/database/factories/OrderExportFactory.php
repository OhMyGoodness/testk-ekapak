<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Packages\Export\Enums\OrderExportStatus;
use App\Packages\Export\Models\OrderExport;
use App\Packages\Order\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для модели экспорта заказа.
 *
 * @extends Factory<OrderExport>
 */
class OrderExportFactory extends Factory
{
    /**
     * Класс модели, создаваемый фабрикой.
     *
     * @var class-string<OrderExport>
     */
    protected $model = OrderExport::class;

    /**
     * Определение состояния модели по умолчанию.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id'    => Order::factory(),
            'status'      => OrderExportStatus::Pending,
            'attempts'    => 0,
            'last_error'  => null,
            'exported_at' => null,
        ];
    }
}
