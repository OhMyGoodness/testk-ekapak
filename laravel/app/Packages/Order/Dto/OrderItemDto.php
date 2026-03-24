<?php

declare(strict_types=1);

namespace App\Packages\Order\Dto;

/**
 * DTO позиции заказа.
 */
final readonly class OrderItemDto
{
    /**
     * @param int $id Идентификатор позиции.
     * @param int $productId Идентификатор товара.
     * @param string $productName Название товара.
     * @param int $quantity Количество.
     * @param string $unitPrice Цена за единицу.
     * @param string $totalPrice Общая стоимость позиции.
     */
    public function __construct(
        public int $id,
        public int $productId,
        public string $productName,
        public int $quantity,
        public string $unitPrice,
        public string $totalPrice,
    ) {}
}
