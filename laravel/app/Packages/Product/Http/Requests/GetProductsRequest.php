<?php

declare(strict_types=1);

namespace App\Packages\Product\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * Запрос на получение списка товаров.
 */
#[OA\Schema(
    schema: 'GetProductsRequest',
    title: 'Параметры запроса списка товаров',
    description: 'Фильтры и пагинация для получения списка товаров',
    properties: [
        new OA\Property(property: 'category', type: 'string', description: 'Фильтр по категории', nullable: true, example: 'Фильтры'),
        new OA\Property(property: 'search', type: 'string', description: 'Поиск по наименованию или артикулу', nullable: true, example: 'масляный'),
        new OA\Property(property: 'per_page', type: 'integer', description: 'Количество элементов на странице', nullable: true, minimum: 1, maximum: 100, example: 15),
    ],
)]
class GetProductsRequest extends FormRequest
{
    /**
     * Проверяет авторизацию запроса.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Правила валидации запроса.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category' => ['nullable', 'string', 'max:255'],
            'search'   => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
