<?php

declare(strict_types=1);

namespace App\Packages\Product\Http\Resources;

use App\Packages\Product\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ресурс товара.
 *
 * @mixin Product
 */
class ProductResource extends JsonResource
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
            'id'             => $this->id,
            'name'           => $this->name,
            'sku'            => $this->sku,
            'price'          => $this->price,
            'stock_quantity' => $this->stock_quantity,
            'category'       => $this->category,
        ];
    }
}
