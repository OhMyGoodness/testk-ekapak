<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Requests;

use App\Packages\Order\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

/**
 * Запрос на получение списка заказов.
 */
#[OA\Schema(
    schema: 'GetOrdersRequest',
    title: 'Параметры запроса списка заказов',
    description: 'Фильтры и пагинация для получения списка заказов',
    properties: [
        new OA\Property(property: 'status', ref: '#/components/schemas/OrderStatus', description: 'Фильтр по статусу', nullable: true),
        new OA\Property(property: 'customer_id', type: 'integer', description: 'Фильтр по идентификатору клиента', nullable: true, example: 1),
        new OA\Property(property: 'date_from', type: 'string', format: 'date', description: 'Дата начала периода', nullable: true, example: '2026-01-01'),
        new OA\Property(property: 'date_to', type: 'string', format: 'date', description: 'Дата конца периода', nullable: true, example: '2026-12-31'),
        new OA\Property(property: 'per_page', type: 'integer', description: 'Количество элементов на странице', nullable: true, minimum: 1, maximum: 100, example: 15),
    ],
)]
class GetOrdersRequest extends FormRequest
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
            'status'      => ['nullable', 'string', Rule::in(array_column(OrderStatus::cases(), 'value'))],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'date_from'   => ['nullable', 'date'],
            'date_to'     => ['nullable', 'date', 'after_or_equal:date_from'],
            'per_page'    => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
