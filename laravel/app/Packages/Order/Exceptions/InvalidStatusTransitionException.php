<?php

declare(strict_types=1);

namespace App\Packages\Order\Exceptions;

use App\Packages\Order\Enums\OrderStatus;
use DomainException;

/**
 * Исключение: недопустимый переход между статусами заказа.
 */
class InvalidStatusTransitionException extends DomainException
{
    /**
     * @param OrderStatus $currentStatus Текущий статус заказа.
     * @param OrderStatus $targetStatus Целевой статус заказа.
     */
    public function __construct(OrderStatus $currentStatus, OrderStatus $targetStatus)
    {
        parent::__construct(
            "Недопустимый переход статуса заказа: '{$currentStatus->value}' → '{$targetStatus->value}'."
        );
    }
}
