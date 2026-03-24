<?php

declare(strict_types=1);

namespace App\Packages\Product\Providers;

use App\Packages\Product\Http\Controllers\ProductController;
use App\Packages\Product\Repositories\ProductRepository;
use App\Packages\Product\Repositories\ProductRepositoryInterface;
use App\Packages\Product\Services\ProductService;
use App\Packages\Product\Services\ProductServiceInterface;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Сервис-провайдер пакета Product.
 */
class ProductServiceProvider extends ServiceProvider
{
    /**
     * Регистрирует привязки репозиториев и сервисов пакета Product.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(ProductServiceInterface::class, ProductService::class);
    }

    /**
     * Инициализирует роуты пакета Product.
     *
     * @return void
     */
    public function boot(): void
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group(function (): void {
                Route::get('products', [ProductController::class, 'index']);
            });
    }
}
