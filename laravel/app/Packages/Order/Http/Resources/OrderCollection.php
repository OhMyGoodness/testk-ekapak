<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Resources;

use App\Packages\Shared\Http\Resources\BaseResourceCollection;
use OpenApi\Attributes as OA;

/**
 * Коллекция ресурсов заказов.
 */
#[OA\Schema(
    schema: 'OrderCollection',
    title: 'Список заказов',
    description: 'Пагинированный список заказов',
    properties: [
        new OA\Property(property: 'data', type: 'array', description: 'Массив заказов', items: new OA\Items(ref: '#/components/schemas/OrderResource')),
        new OA\Property(property: 'links', ref: '#/components/schemas/PaginationLinks', description: 'Ссылки пагинации'),
        new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMeta', description: 'Метаданные пагинации'),
    ],
)]
class OrderCollection extends BaseResourceCollection
{
    /**
     * Класс ресурса для элементов коллекции.
     *
     * @var class-string
     */
    public $collects = OrderResource::class;
}
