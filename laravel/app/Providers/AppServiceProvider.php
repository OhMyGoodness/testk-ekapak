<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

/**
 * Основной провайдер приложения.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Регистрирует сервисы приложения.
     *
     * @return void
     */
    public function register(): void
    {
        //
    }

    /**
     * Инициализирует сервисы приложения.
     *
     * @return void
     */
    public function boot(): void
    {
        RateLimiter::for('orders-store', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });
    }
}
