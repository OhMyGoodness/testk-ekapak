<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Коллекция ресурсов заказов.
 */
class OrderCollection extends ResourceCollection
{
    /**
     * Класс ресурса для элементов коллекции.
     *
     * @var class-string
     */
    public $collects = OrderResource::class;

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
