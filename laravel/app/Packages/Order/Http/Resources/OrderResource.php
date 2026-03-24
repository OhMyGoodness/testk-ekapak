<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Resources;

use App\Packages\Customer\Http\Resources\CustomerResource;
use App\Packages\Order\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ресурс заказа.
 *
 * @mixin Order
 */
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
