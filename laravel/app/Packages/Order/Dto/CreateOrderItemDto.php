<?php

declare(strict_types=1);

namespace App\Packages\Order\Dto;

/**
 * DTO для создания позиции заказа.
 */
final readonly class CreateOrderItemDto
{
    /**
     * @param int $productId Идентификатор товара.
     * @param int $quantity Количество.
     */
    public function __construct(
        public int $productId,
        public int $quantity,
    ) {}
}
