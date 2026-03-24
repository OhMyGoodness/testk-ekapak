<?php

declare(strict_types=1);

namespace App\Packages\Product\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Запрос на получение списка товаров.
 */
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
