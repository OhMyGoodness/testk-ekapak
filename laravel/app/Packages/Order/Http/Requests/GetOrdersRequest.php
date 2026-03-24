<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Requests;

use App\Packages\Order\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Запрос на получение списка заказов.
 */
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
