<?php

declare(strict_types=1);

namespace App\Packages\Customer\Http\Resources;

use App\Packages\Customer\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ресурс клиента.
 *
 * @mixin Customer
 */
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
