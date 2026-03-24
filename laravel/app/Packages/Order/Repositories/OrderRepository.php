<?php

declare(strict_types=1);

namespace App\Packages\Order\Repositories;

use App\Packages\Order\Dto\OrderListFilterDto;
use App\Packages\Order\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Репозиторий заказов.
 */
class OrderRepository implements OrderRepositoryInterface
{
    /**
     * Создаёт новый заказ.
     *
     * @param array<string, mixed> $attributes Атрибуты заказа.
     * @return Order
     */
    public function create(array $attributes): Order
    {
        return Order::create($attributes);
    }

    /**
     * Создаёт заказ вместе с позициями в одной операции и загружает связи items.product и customer.
     *
     * @param array<string, mixed> $orderData Атрибуты заказа.
     * @param array<int, array<string, mixed>> $itemsData Массив данных позиций заказа.
     * @return Order
     */
    public function createWithItems(array $orderData, array $itemsData): Order
    {
        $order = Order::create($orderData);

        foreach ($itemsData as $item) {
            $order->items()->create($item);
        }

        $order->load(['items.product', 'customer']);

        return $order;
    }

    /**
     * Возвращает заказ по идентификатору с загруженными связями items.product и customer.
     *
     * @param int $id Идентификатор заказа.
     * @return Order
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если заказ не найден.
     */
    public function getById(int $id): Order
    {
        return Order::with(['items.product', 'customer'])->findOrFail($id);
    }

    /**
     * Возвращает постраничный список заказов по фильтрам.
     *
     * @param OrderListFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(OrderListFilterDto $filter): LengthAwarePaginator
    {
        $query = Order::with(['items.product', 'customer']);

        if ($filter->status !== null) {
            $query->byStatus($filter->status);
        }

        if ($filter->customerId !== null) {
            $query->byCustomer($filter->customerId);
        }

        if ($filter->dateFrom !== null || $filter->dateTo !== null) {
            $query->byDateRange($filter->dateFrom, $filter->dateTo);
        }

        return $query->paginate(
            perPage: $filter->perPage,
            page: $filter->page,
        );
    }

    /**
     * Обновляет статус переданного заказа и дополнительные поля, перезагружает связи.
     *
     * @param Order $order Модель заказа.
     * @param string $status Новый статус.
     * @param array<string, mixed> $extra Дополнительные поля.
     * @return Order
     */
    public function updateStatus(Order $order, string $status, array $extra = []): Order
    {
        $order->update(array_merge(['status' => $status], $extra));
        $order->load(['items.product', 'customer']);

        return $order;
    }

    /**
     * Возвращает заказ по идентификатору или бросает исключение.
     *
     * @param int $id Идентификатор заказа.
     * @return Order
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если заказ не найден.
     */
    public function findOrFail(int $id): Order
    {
        return Order::findOrFail($id);
    }
}
