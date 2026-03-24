<?php

declare(strict_types=1);

namespace App\Packages\Order\Dto;

use App\Packages\Order\Enums\OrderStatus;

/**
 * DTO для обновления статуса заказа.
 */
final readonly class UpdateOrderStatusDto
{
    /**
     * @param int $orderId Идентификатор заказа.
     * @param OrderStatus $newStatus Новый статус заказа.
     */
    public function __construct(
        public int $orderId,
        public OrderStatus $newStatus,
    ) {}
}
