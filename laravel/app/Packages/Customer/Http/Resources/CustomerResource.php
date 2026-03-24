<?php

declare(strict_types=1);

namespace App\Packages\Customer\Http\Resources;

use App\Packages\Customer\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

/**
 * Ресурс клиента.
 *
 * @mixin Customer
 */
#[OA\Schema(
    schema: 'CustomerResource',
    title: 'Ресурс клиента',
    description: 'API-представление клиента. Поля соответствуют модели Customer.',
    allOf: [new OA\Schema(ref: '#/components/schemas/Customer')],
)]
class CustomerResource extends JsonResource
{
    /**
     * Преобразует ресурс в массив.
     *
     * @param Request $request HTTP-запрос.
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
