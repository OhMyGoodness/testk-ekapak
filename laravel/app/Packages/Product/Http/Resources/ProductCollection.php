<?php

declare(strict_types=1);

namespace App\Packages\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Коллекция ресурсов товаров.
 */
class ProductCollection extends ResourceCollection
{
    /**
     * Класс ресурса для элементов коллекции.
     *
     * @var class-string
     */
    public $collects = ProductResource::class;

    /**
     * Преобразует коллекцию в массив.
     *
     * @param Request $request HTTP-запрос.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }
}
