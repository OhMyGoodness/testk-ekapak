<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Resources;

use App\Packages\Order\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ресурс позиции заказа.
 *
 * @mixin OrderItem
 */
class OrderItemResource extends JsonResource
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
            'product_id'   => $this->product_id,
            'product_name' => $this->product->name,
            'quantity'     => $this->quantity,
            'unit_price'   => $this->unit_price,
            'total_price'  => $this->total_price,
        ];
    }
}
