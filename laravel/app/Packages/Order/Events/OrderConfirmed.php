<?php

declare(strict_types=1);

namespace App\Packages\Order\Events;

use App\Packages\Order\Models\Order;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Событие подтверждения заказа.
 *
 * Диспатчится при переходе заказа в статус "confirmed".
 */
class OrderConfirmed
{
    use Dispatchable;
    use SerializesModels;

    /**
     * Создание экземпляра события.
     *
     * @param Order $order Подтверждённый заказ.
     */
    public function __construct(
        public readonly Order $order,
    ) {}
}
