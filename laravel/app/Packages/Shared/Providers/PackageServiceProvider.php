<?php

declare(strict_types=1);

namespace App\Packages\Shared\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Базовый провайдер пакета.
 */
abstract class PackageServiceProvider extends ServiceProvider
{
    /**
     * Регистрация маршрутов API v1.
     *
     * @param string $routesPath Путь к файлу маршрутов.
     * @return void
     */
    protected function registerApiRoutes(string $routesPath): void
    {
        Route::prefix('api/v1')
            ->middleware('api')
            ->group($routesPath);
    }
}
