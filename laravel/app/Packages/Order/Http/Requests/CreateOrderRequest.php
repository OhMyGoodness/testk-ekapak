<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

/**
 * Запрос на создание заказа.
 */
#[OA\Schema(
    schema: 'CreateOrderRequest',
    title: 'Запрос на создание заказа',
    description: 'Данные для создания нового заказа',
    required: ['customer_id', 'items'],
    properties: [
        new OA\Property(property: 'customer_id', type: 'integer', description: 'Идентификатор клиента', example: 1),
        new OA\Property(
            property: 'items',
            type: 'array',
            description: 'Позиции заказа',
            items: new OA\Items(
                required: ['product_id', 'quantity'],
                properties: [
                    new OA\Property(property: 'product_id', type: 'integer', description: 'Идентификатор товара', example: 5),
                    new OA\Property(property: 'quantity', type: 'integer', description: 'Количество', minimum: 1, example: 2),
                ],
            ),
        ),
    ],
)]
class CreateOrderRequest extends FormRequest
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
            'customer_id'        => ['required', 'integer', 'exists:customers,id'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
        ];
    }
}
