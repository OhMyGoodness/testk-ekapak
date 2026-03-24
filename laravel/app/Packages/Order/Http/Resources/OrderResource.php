<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Resources;

use App\Packages\Order\Dto\OrderDto;
use App\Packages\Order\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * Ресурс заказа.
 *
 * Поддерживает как Eloquent-модель Order, так и OrderDto.
 *
 * @mixin Order
 */
#[OA\Schema(
    schema: 'OrderResource',
    title: 'Ресурс заказа',
    description: 'API-представление заказа. Наследует свойства модели Order (customer_id и updated_at не возвращаются), добавляет вложенные объекты клиента и позиций.',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/Order'),
        new OA\Schema(properties: [
            new OA\Property(property: 'customer', ref: '#/components/schemas/CustomerResource', description: 'Клиент'),
            new OA\Property(property: 'items', type: 'array', description: 'Позиции заказа', items: new OA\Items(ref: '#/components/schemas/OrderItemResource')),
        ]),
    ],
)]
class OrderResource extends JsonResource
{
    /**
     * Преобразует ресурс в массив.
     *
     * Поддерживает два источника данных:
     * — OrderDto (readonly DTO с публичными свойствами),
     * — Eloquent-модель Order (с загруженными связями customer и items).
     *
     * @param Request $request HTTP-запрос.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $resource = $this->resource;

        if ($resource instanceof OrderDto) {
            return [
                'id'           => $resource->id,
                'status'       => $resource->status,
                'total_amount' => $resource->totalAmount,
                'confirmed_at' => $resource->confirmedAt,
                'shipped_at'   => $resource->shippedAt,
                'created_at'   => $resource->createdAt,
                'customer'     => [
                    'id'    => $resource->customerId,
                    'name'  => $resource->customerName,
                    'email' => $resource->customerEmail,
                    'phone' => $resource->customerPhone,
                ],
                'items' => array_map(
                    fn ($item) => (new OrderItemResource($item))->toArray($request),
                    $resource->items,
                ),
            ];
        }

        /** @var Order $resource */
        return [
            'id'           => $this->id,
            'status'       => $this->status->value,
            'total_amount' => $this->total_amount,
            'confirmed_at' => $this->confirmed_at?->toISOString(),
            'shipped_at'   => $this->shipped_at?->toISOString(),
            'created_at'   => $this->created_at->toISOString(),
            'customer'     => new \App\Packages\Customer\Http\Resources\CustomerResource($this->whenLoaded('customer')),
            'items'        => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
