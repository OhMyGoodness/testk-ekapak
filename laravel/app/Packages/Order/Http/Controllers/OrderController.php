<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Controllers;

use App\Packages\Order\Dto\CreateOrderDto;
use App\Packages\Order\Dto\CreateOrderItemDto;
use App\Packages\Order\Dto\OrderListFilterDto;
use App\Packages\Order\Dto\UpdateOrderStatusDto;
use App\Packages\Order\Enums\OrderStatus;
use App\Packages\Order\Http\Requests\CreateOrderRequest;
use App\Packages\Order\Http\Requests\GetOrdersRequest;
use App\Packages\Order\Http\Requests\UpdateOrderStatusRequest;
use App\Packages\Order\Http\Resources\OrderCollection;
use App\Packages\Order\Http\Resources\OrderResource;
use App\Packages\Order\Models\Order;
use App\Packages\Order\Services\OrderServiceInterface;
use App\Packages\Shared\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Контроллер управления заказами.
 */
class OrderController extends Controller
{
    /**
     * @param OrderServiceInterface $orderService Сервис заказов.
     */
    public function __construct(
        private readonly OrderServiceInterface $orderService,
    ) {}

    /**
     * Создаёт новый заказ.
     *
     * @param CreateOrderRequest $request Запрос на создание заказа.
     * @return JsonResponse
     *
     * @throws \App\Packages\Product\Exceptions\InsufficientStockException Если товара недостаточно на складе.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если связанная сущность не найдена.
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        $items = array_map(
            fn (array $item) => new CreateOrderItemDto(
                productId: $item['product_id'],
                quantity: $item['quantity'],
            ),
            $request->validated('items'),
        );

        $createDto = new CreateOrderDto(
            customerId: $request->validated('customer_id'),
            items: $items,
        );

        $orderDto = $this->orderService->create($createDto);

        $order = Order::with(['items.product', 'customer'])->findOrFail($orderDto->id);

        return (new OrderResource($order))->response()->setStatusCode(201);
    }

    /**
     * Возвращает список заказов с пагинацией.
     *
     * @param GetOrdersRequest $request Запрос с фильтрами.
     * @return OrderCollection
     */
    public function index(GetOrdersRequest $request): OrderCollection
    {
        $status = $request->validated('status')
            ? OrderStatus::from($request->validated('status'))
            : null;

        $filter = new OrderListFilterDto(
            status: $status,
            customerId: $request->validated('customer_id') !== null
                ? (int) $request->validated('customer_id')
                : null,
            dateFrom: $request->validated('date_from'),
            dateTo: $request->validated('date_to'),
            perPage: (int) ($request->validated('per_page') ?? 15),
        );

        return new OrderCollection($this->orderService->getList($filter));
    }

    /**
     * Возвращает заказ по идентификатору.
     *
     * @param int $id Идентификатор заказа.
     * @return OrderResource
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если заказ не найден.
     */
    public function show(int $id): OrderResource
    {
        $order = Order::with(['items.product', 'customer'])->findOrFail($id);

        return new OrderResource($order);
    }

    /**
     * Обновляет статус заказа.
     *
     * @param UpdateOrderStatusRequest $request Запрос на обновление статуса.
     * @param int $id Идентификатор заказа.
     * @return OrderResource
     *
     * @throws \App\Packages\Order\Exceptions\InvalidStatusTransitionException Если переход недопустим.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если заказ не найден.
     */
    public function updateStatus(UpdateOrderStatusRequest $request, int $id): OrderResource
    {
        $dto = new UpdateOrderStatusDto(
            orderId: $id,
            newStatus: OrderStatus::from($request->validated('status')),
        );

        $this->orderService->updateStatus($dto);

        $order = Order::with(['items.product', 'customer'])->findOrFail($id);

        return new OrderResource($order);
    }
}
