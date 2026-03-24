<?php

declare(strict_types=1);

namespace App\Packages\Order\Repositories;

use App\Packages\Order\Dto\OrderListFilterDto;
use App\Packages\Order\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Интерфейс репозитория заказов.
 */
interface OrderRepositoryInterface
{
    /**
     * Создаёт новый заказ.
     *
     * @param array<string, mixed> $attributes Атрибуты заказа.
     * @return Order
     */
    public function create(array $attributes): Order;

    /**
     * Создаёт заказ вместе с позициями в одной операции и загружает связи.
     *
     * @param array<string, mixed> $orderData Атрибуты заказа.
     * @param array<int, array<string, mixed>> $itemsData Массив данных позиций заказа.
     * @return Order
     */
    public function createWithItems(array $orderData, array $itemsData): Order;

    /**
     * Возвращает заказ по идентификатору с загруженными связями.
     *
     * @param int $id Идентификатор заказа.
     * @return Order
     *
     * @throws ModelNotFoundException Если заказ не найден.
     */
    public function getById(int $id): Order;

    /**
     * Возвращает постраничный список заказов по фильтрам.
     *
     * @param OrderListFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(OrderListFilterDto $filter): LengthAwarePaginator;

    /**
     * Обновляет статус переданного заказа и дополнительные поля.
     *
     * @param Order $order Модель заказа.
     * @param string $status Новый статус.
     * @param array<string, mixed> $extra Дополнительные поля.
     * @return Order
     */
    public function updateStatus(Order $order, string $status, array $extra = []): Order;

    /**
     * Возвращает заказ по идентификатору или бросает исключение.
     *
     * @param int $id Идентификатор заказа.
     * @return Order
     *
     * @throws ModelNotFoundException Если заказ не найден.
     */
    public function findOrFail(int $id): Order;
}
