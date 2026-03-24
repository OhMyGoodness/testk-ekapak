<?php

declare(strict_types=1);

namespace App\Packages\Order\Dto;

use App\Packages\Order\Models\Order;

/**
 * DTO заказа.
 */
final readonly class OrderDto
{
    /**
     * @param int $id Идентификатор заказа.
     * @param string $status Статус заказа.
     * @param string $totalAmount Сумма заказа.
     * @param string|null $confirmedAt Дата подтверждения.
     * @param string|null $shippedAt Дата отгрузки.
     * @param string $createdAt Дата создания.
     * @param int $customerId Идентификатор клиента.
     * @param string $customerName Имя клиента.
     * @param string $customerEmail Email клиента.
     * @param string|null $customerPhone Телефон клиента.
     * @param list<OrderItemDto> $items Позиции заказа.
     */
    public function __construct(
        public int $id,
        public string $status,
        public string $totalAmount,
        public ?string $confirmedAt,
        public ?string $shippedAt,
        public string $createdAt,
        public int $customerId,
        public string $customerName,
        public string $customerEmail,
        public ?string $customerPhone,
        public array $items,
    ) {}

    /**
     * Создаёт DTO из модели заказа с загруженными связями items.product и customer.
     *
     * @param Order $order Модель заказа.
     * @return self
     */
    public static function fromModel(Order $order): self
    {
        $items = $order->items->map(function ($item): OrderItemDto {
            return new OrderItemDto(
                id: $item->id,
                productId: $item->product_id,
                productName: $item->product->name,
                quantity: $item->quantity,
                unitPrice: (string) $item->unit_price,
                totalPrice: (string) $item->total_price,
            );
        })->all();

        return new self(
            id: $order->id,
            status: $order->status->value,
            totalAmount: (string) $order->total_amount,
            confirmedAt: $order->confirmed_at?->toIso8601String(),
            shippedAt: $order->shipped_at?->toIso8601String(),
            createdAt: $order->created_at->toIso8601String(),
            customerId: $order->customer->id,
            customerName: $order->customer->name,
            customerEmail: $order->customer->email,
            customerPhone: $order->customer->phone,
            items: $items,
        );
    }
}
