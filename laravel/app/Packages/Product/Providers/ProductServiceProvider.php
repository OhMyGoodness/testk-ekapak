<?php

declare(strict_types=1);

namespace App\Packages\Product\Providers;

use App\Packages\Product\Repositories\CachedProductRepository;
use App\Packages\Product\Repositories\ProductRepository;
use App\Packages\Product\Repositories\ProductRepositoryInterface;
use App\Packages\Product\Services\ProductService;
use App\Packages\Product\Services\ProductServiceInterface;
use App\Packages\Shared\Providers\PackageServiceProvider;

/**
 * Сервис-провайдер пакета Product.
 */
class ProductServiceProvider extends PackageServiceProvider
{
    /**
     * Регистрирует привязки репозиториев и сервисов пакета Product.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(ProductRepositoryInterface::class, function (): CachedProductRepository {
            return new CachedProductRepository(new ProductRepository());
        });
        $this->app->bind(ProductServiceInterface::class, ProductService::class);
    }

    /**
     * Инициализирует роуты пакета Product.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->registerApiRoutes(__DIR__ . '/../Routes/api_v1.php');
    }
}
