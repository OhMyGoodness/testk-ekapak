<?php

declare(strict_types=1);

namespace App\Packages\Order\Providers;

use App\Packages\Order\Repositories\OrderRepository;
use App\Packages\Order\Repositories\OrderRepositoryInterface;
use App\Packages\Order\Services\OrderService;
use App\Packages\Order\Services\OrderServiceInterface;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Сервис-провайдер пакета Order.
 */
class OrderServiceProvider extends ServiceProvider
{
    /**
     * Регистрирует привязки репозиториев и сервисов пакета Order.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
        $this->app->bind(OrderServiceInterface::class, OrderService::class);
    }

    /**
     * Инициализирует роуты пакета Order.
     *
     * @return void
     */
    public function boot(): void
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(__DIR__ . '/../Routes/api_v1.php');
    }
}
