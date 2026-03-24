<?php

declare(strict_types=1);

namespace App\Packages\Customer\Repositories;

use App\Packages\Customer\Models\Customer;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Интерфейс репозитория клиентов.
 */
interface CustomerRepositoryInterface
{
    /**
     * Возвращает клиента по идентификатору или бросает исключение.
     *
     * @param int $id Идентификатор клиента.
     * @return Customer
     *
     * @throws ModelNotFoundException Если клиент не найден.
     */
    public function findOrFail(int $id): Customer;
}
