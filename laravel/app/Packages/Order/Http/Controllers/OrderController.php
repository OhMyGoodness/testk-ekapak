<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Controllers;

use App\Packages\Order\Dto\CreateOrderDto;
use App\Packages\Order\Dto\CreateOrderItemDto;
use App\Packages\Order\Dto\OrderListFilterDto;
use App\Packages\Order\Dto\UpdateOrderStatusDto;
use App\Packages\Order\Enums\OrderStatus;
use App\Packages\Order\Exceptions\InvalidStatusTransitionException;
use App\Packages\Order\Http\Requests\CreateOrderRequest;
use App\Packages\Order\Http\Requests\GetOrdersRequest;
use App\Packages\Order\Http\Requests\UpdateOrderStatusRequest;
use App\Packages\Order\Http\Resources\OrderCollection;
use App\Packages\Order\Http\Resources\OrderResource;
use App\Packages\Order\Models\Order;
use App\Packages\Order\Services\OrderServiceInterface;
use App\Packages\Product\Exceptions\InsufficientStockException;
use App\Packages\Shared\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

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
     * @throws InsufficientStockException Если товара недостаточно на складе.
     * @throws ModelNotFoundException Если связанная сущность не найдена.
     */
    #[OA\Post(
        path: '/orders',
        summary: 'Создание заказа',
        description: 'Создаёт новый заказ. Списывает остатки товаров со склада. Rate limit: 10 запросов в минуту.',
        tags: ['Заказы'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/CreateOrderRequest'),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Заказ создан', content: new OA\JsonContent(
                properties: [new OA\Property(property: 'data', ref: '#/components/schemas/OrderResource')],
            )),
            new OA\Response(response: 404, description: 'Клиент или товар не найден', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundError')),
            new OA\Response(response: 422, description: 'Ошибка валидации или недостаточно товара на складе', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
            new OA\Response(response: 429, description: 'Превышен лимит запросов'),
        ],
    )]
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
    #[OA\Get(
        path: '/orders',
        summary: 'Список заказов',
        description: 'Возвращает пагинированный список заказов с возможностью фильтрации по статусу, клиенту и диапазону дат.',
        tags: ['Заказы'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', description: 'Фильтр по статусу', required: false, schema: new OA\Schema(ref: '#/components/schemas/OrderStatus')),
            new OA\Parameter(name: 'customer_id', in: 'query', description: 'Фильтр по идентификатору клиента', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'date_from', in: 'query', description: 'Дата начала периода', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'date_to', in: 'query', description: 'Дата конца периода', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Количество элементов на странице', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)),
            new OA\Parameter(name: 'page', in: 'query', description: 'Номер страницы', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Список заказов', content: new OA\JsonContent(ref: '#/components/schemas/OrderCollection')),
            new OA\Response(response: 422, description: 'Ошибка валидации', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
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
     * @throws ModelNotFoundException Если заказ не найден.
     */
    #[OA\Get(
        path: '/orders/{id}',
        summary: 'Детали заказа',
        description: 'Возвращает детальную информацию о заказе, включая клиента и позиции.',
        tags: ['Заказы'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', description: 'Идентификатор заказа', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Детали заказа', content: new OA\JsonContent(
                properties: [new OA\Property(property: 'data', ref: '#/components/schemas/OrderResource')],
            )),
            new OA\Response(response: 404, description: 'Заказ не найден', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundError')),
        ],
    )]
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
     * @throws InvalidStatusTransitionException Если переход недопустим.
     * @throws ModelNotFoundException Если заказ не найден.
     */
    #[OA\Patch(
        path: '/orders/{id}/status',
        summary: 'Обновление статуса заказа',
        description: 'Обновляет статус заказа. Допустимые переходы: new→confirmed/cancelled, confirmed→processing/cancelled, processing→shipped, shipped→completed.',
        tags: ['Заказы'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', description: 'Идентификатор заказа', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateOrderStatusRequest'),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Статус обновлён', content: new OA\JsonContent(
                properties: [new OA\Property(property: 'data', ref: '#/components/schemas/OrderResource')],
            )),
            new OA\Response(response: 404, description: 'Заказ не найден', content: new OA\JsonContent(ref: '#/components/schemas/NotFoundError')),
            new OA\Response(response: 422, description: 'Недопустимый переход статуса', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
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
