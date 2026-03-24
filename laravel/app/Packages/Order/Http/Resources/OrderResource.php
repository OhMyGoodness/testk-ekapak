<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Resources;

use App\Packages\Customer\Http\Resources\CustomerResource;
use App\Packages\Order\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * Ресурс заказа.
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
     * @param Request $request HTTP-запрос.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'status'       => $this->status->value,
            'total_amount' => $this->total_amount,
            'confirmed_at' => $this->confirmed_at?->toISOString(),
            'shipped_at'   => $this->shipped_at?->toISOString(),
            'created_at'   => $this->created_at->toISOString(),
            'customer'     => new CustomerResource($this->whenLoaded('customer')),
            'items'        => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
