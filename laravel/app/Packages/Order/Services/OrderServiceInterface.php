<?php

declare(strict_types=1);

namespace App\Packages\Order\Services;

use App\Packages\Order\Dto\CreateOrderDto;
use App\Packages\Order\Dto\OrderDto;
use App\Packages\Order\Dto\OrderListFilterDto;
use App\Packages\Order\Dto\UpdateOrderStatusDto;
use App\Packages\Order\Exceptions\InvalidStatusTransitionException;
use App\Packages\Product\Exceptions\InsufficientStockException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Интерфейс сервиса заказов.
 */
interface OrderServiceInterface
{
    /**
     * Создаёт новый заказ.
     *
     * @param CreateOrderDto $dto Данные для создания заказа.
     * @return OrderDto
     *
     * @throws InsufficientStockException Если товара недостаточно на складе.
     * @throws ModelNotFoundException Если товар не найден.
     */
    public function create(CreateOrderDto $dto): OrderDto;

    /**
     * Возвращает заказ по идентификатору с загруженными связями.
     *
     * @param int $id Идентификатор заказа.
     * @return OrderDto
     *
     * @throws ModelNotFoundException Если заказ не найден.
     */
    public function getById(int $id): OrderDto;

    /**
     * Возвращает постраничный список заказов по фильтрам.
     *
     * @param OrderListFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(OrderListFilterDto $filter): LengthAwarePaginator;

    /**
     * Обновляет статус заказа.
     *
     * @param UpdateOrderStatusDto $dto Данные для обновления статуса.
     * @return OrderDto
     *
     * @throws InvalidStatusTransitionException Если переход между статусами недопустим.
     * @throws ModelNotFoundException Если заказ не найден.
     */
    public function updateStatus(UpdateOrderStatusDto $dto): OrderDto;
}
