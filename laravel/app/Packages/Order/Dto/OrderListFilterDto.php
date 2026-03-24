<?php

declare(strict_types=1);

namespace App\Packages\Order\Dto;

use App\Packages\Order\Enums\OrderStatus;

/**
 * DTO для фильтрации списка заказов.
 */
final readonly class OrderListFilterDto
{
    /**
     * @param OrderStatus|null $status Статус заказа.
     * @param int|null $customerId Идентификатор клиента.
     * @param string|null $dateFrom Дата начала диапазона.
     * @param string|null $dateTo Дата конца диапазона.
     * @param int $page Номер страницы.
     * @param int $perPage Количество элементов на странице.
     */
    public function __construct(
        public ?OrderStatus $status = null,
        public ?int $customerId = null,
        public ?string $dateFrom = null,
        public ?string $dateTo = null,
        public int $page = 1,
        public int $perPage = 15,
    ) {}
}
