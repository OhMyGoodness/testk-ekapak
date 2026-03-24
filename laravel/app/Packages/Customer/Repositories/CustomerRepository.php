<?php

declare(strict_types=1);

namespace App\Packages\Customer\Repositories;

use App\Packages\Customer\Models\Customer;

/**
 * Репозиторий клиентов.
 */
class CustomerRepository implements CustomerRepositoryInterface
{
    /**
     * Возвращает клиента по идентификатору или бросает исключение.
     *
     * @param int $id Идентификатор клиента.
     * @return Customer
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если клиент не найден.
     */
    public function findOrFail(int $id): Customer
    {
        return Customer::findOrFail($id);
    }
}
