<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Resources;

use App\Packages\Order\Dto\OrderItemDto;
use App\Packages\Order\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * Ресурс позиции заказа.
 *
 * Поддерживает как Eloquent-модель OrderItem, так и OrderItemDto.
 *
 * @mixin OrderItem
 */
#[OA\Schema(
    schema: 'OrderItemResource',
    title: 'Ресурс позиции заказа',
    description: 'API-представление позиции заказа. Наследует свойства модели OrderItem (order_id не возвращается), добавляет наименование товара из связи.',
    allOf: [
        new OA\Schema(ref: '#/components/schemas/OrderItem'),
        new OA\Schema(properties: [
            new OA\Property(property: 'product_name', type: 'string', description: 'Наименование товара (из связи Product)', example: 'Масляный фильтр'),
        ]),
    ],
)]
class OrderItemResource extends JsonResource
{
    /**
     * Преобразует ресурс в массив.
     *
     * Поддерживает два источника данных:
     * — OrderItemDto (readonly DTO с публичными свойствами),
     * — Eloquent-модель OrderItem (с загруженной связью product).
     *
     * @param Request $request HTTP-запрос.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $resource = $this->resource;

        if ($resource instanceof OrderItemDto) {
            return [
                'id'           => $resource->id,
                'product_id'   => $resource->productId,
                'product_name' => $resource->productName,
                'quantity'     => $resource->quantity,
                'unit_price'   => $resource->unitPrice,
                'total_price'  => $resource->totalPrice,
            ];
        }

        /** @var OrderItem $resource */
        return [
            'id'           => $this->id,
            'product_id'   => $this->product_id,
            'product_name' => $this->product->name,
            'quantity'     => $this->quantity,
            'unit_price'   => $this->unit_price,
            'total_price'  => $this->total_price,
        ];
    }
}
