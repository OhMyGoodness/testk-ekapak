<?php

declare(strict_types=1);

namespace App\Packages\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

/**
 * Коллекция ресурсов товаров.
 */
#[OA\Schema(
    schema: 'ProductCollection',
    title: 'Список товаров',
    description: 'Пагинированный список товаров',
    properties: [
        new OA\Property(property: 'data', type: 'array', description: 'Массив товаров', items: new OA\Items(ref: '#/components/schemas/ProductResource')),
        new OA\Property(property: 'links', ref: '#/components/schemas/PaginationLinks', description: 'Ссылки пагинации'),
        new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMeta', description: 'Метаданные пагинации'),
    ],
)]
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
