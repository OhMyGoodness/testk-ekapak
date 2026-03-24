<?php

declare(strict_types=1);

namespace App\Packages\Order\Http\Requests;

use App\Packages\Order\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Запрос на обновление статуса заказа.
 */
class UpdateOrderStatusRequest extends FormRequest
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
            'status' => ['required', 'string', Rule::in(array_column(OrderStatus::cases(), 'value'))],
        ];
    }
}
