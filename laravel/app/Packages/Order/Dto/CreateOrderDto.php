<?php

declare(strict_types=1);

namespace App\Packages\Order\Dto;

/**
 * DTO для создания заказа.
 */
final readonly class CreateOrderDto
{
    /**
     * @param int $customerId Идентификатор клиента.
     * @param list<CreateOrderItemDto> $items Позиции заказа.
     */
    public function __construct(
        public int $customerId,
        public array $items,
    ) {}
}
