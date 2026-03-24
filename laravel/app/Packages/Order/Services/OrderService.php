<?php

declare(strict_types=1);

namespace App\Packages\Order\Services;

use App\Packages\Order\Dto\CreateOrderDto;
use App\Packages\Order\Dto\OrderDto;
use App\Packages\Order\Dto\OrderListFilterDto;
use App\Packages\Order\Dto\UpdateOrderStatusDto;
use App\Packages\Order\Enums\OrderStatus;
use App\Packages\Order\Events\OrderConfirmed;
use App\Packages\Order\Exceptions\InvalidStatusTransitionException;
use App\Packages\Order\Repositories\OrderRepositoryInterface;
use App\Packages\Product\Repositories\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Сервис заказов.
 */
class OrderService implements OrderServiceInterface
{
    /**
     * @param OrderRepositoryInterface $orderRepository Репозиторий заказов.
     * @param ProductRepositoryInterface $productRepository Репозиторий товаров.
     */
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly ProductRepositoryInterface $productRepository,
    ) {}

    /**
     * Создаёт новый заказ в транзакции: резервирует товары, формирует позиции, рассчитывает сумму.
     *
     * @param CreateOrderDto $dto Данные для создания заказа.
     * @return OrderDto
     *
     * @throws \App\Packages\Product\Exceptions\InsufficientStockException Если товара недостаточно на складе.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если товар не найден.
     */
    public function create(CreateOrderDto $dto): OrderDto
    {
        $order = DB::transaction(function () use ($dto) {
            $itemsData = [];
            $totalAmount = 0;

            foreach ($dto->items as $item) {
                $product = $this->productRepository->findOrFail($item->productId);
                $this->productRepository->decrementStock($item->productId, $item->quantity);

                $unitPrice = (float) $product->price;
                $totalPrice = $item->quantity * $unitPrice;
                $totalAmount += $totalPrice;

                $itemsData[] = [
                    'product_id'  => $item->productId,
                    'quantity'    => $item->quantity,
                    'unit_price'  => $unitPrice,
                    'total_price' => $totalPrice,
                ];
            }

            $order = $this->orderRepository->create([
                'customer_id'  => $dto->customerId,
                'status'       => OrderStatus::New->value,
                'total_amount' => $totalAmount,
            ]);

            foreach ($itemsData as $itemData) {
                $order->items()->create($itemData);
            }

            $order->update(['total_amount' => $totalAmount]);

            return $this->orderRepository->getById($order->id);
        });

        return OrderDto::fromModel($order);
    }

    /**
     * Возвращает заказ по идентификатору.
     *
     * @param int $id Идентификатор заказа.
     * @return OrderDto
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если заказ не найден.
     */
    public function getById(int $id): OrderDto
    {
        $order = $this->orderRepository->getById($id);

        return OrderDto::fromModel($order);
    }

    /**
     * Возвращает постраничный список заказов по фильтрам.
     *
     * @param OrderListFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(OrderListFilterDto $filter): LengthAwarePaginator
    {
        return $this->orderRepository->getList($filter);
    }

    /**
     * Обновляет статус заказа с проверкой допустимости перехода.
     * При подтверждении заказа диспатчит событие OrderConfirmed.
     *
     * @param UpdateOrderStatusDto $dto Данные для обновления статуса.
     * @return OrderDto
     *
     * @throws InvalidStatusTransitionException Если переход между статусами недопустим.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если заказ не найден.
     */
    public function updateStatus(UpdateOrderStatusDto $dto): OrderDto
    {
        $order = $this->orderRepository->findOrFail($dto->orderId);

        if (! $order->status->canTransitionTo($dto->newStatus)) {
            throw new InvalidStatusTransitionException($order->status, $dto->newStatus);
        }

        $extra = [];

        if ($dto->newStatus === OrderStatus::Confirmed) {
            $extra['confirmed_at'] = now();
        } elseif ($dto->newStatus === OrderStatus::Shipped) {
            $extra['shipped_at'] = now();
        }

        $order = $this->orderRepository->updateStatus($dto->orderId, $dto->newStatus->value, $extra);

        if ($dto->newStatus === OrderStatus::Confirmed) {
            event(new OrderConfirmed($order));
        }

        return OrderDto::fromModel($order);
    }
}
