<?php

declare(strict_types=1);

namespace App\Packages\Shared\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Базовая коллекция ресурсов с пагинацией.
 */
class BaseResourceCollection extends ResourceCollection
{
    /**
     * Преобразование коллекции в массив.
     *
     * @param Request $request Запрос.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return ['data' => $this->collection];
    }
}
