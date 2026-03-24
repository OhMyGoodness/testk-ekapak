<?php

declare(strict_types=1);

namespace App\Packages\Customer\Providers;

use App\Packages\Customer\Repositories\CustomerRepository;
use App\Packages\Customer\Repositories\CustomerRepositoryInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Сервис-провайдер пакета Customer.
 */
class CustomerServiceProvider extends ServiceProvider
{
    /**
     * Регистрирует привязки репозиториев пакета Customer.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
    }
}
