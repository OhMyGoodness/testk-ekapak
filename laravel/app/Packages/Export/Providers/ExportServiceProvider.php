<?php

declare(strict_types=1);

namespace App\Packages\Export\Providers;

use App\Packages\Export\Listeners\ExportOrderListener;
use App\Packages\Export\Repositories\OrderExportRepository;
use App\Packages\Export\Repositories\OrderExportRepositoryInterface;
use App\Packages\Order\Events\OrderConfirmed;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

/**
 * Сервис-провайдер пакета Export.
 */
class ExportServiceProvider extends ServiceProvider
{
    /**
     * Регистрирует привязки репозиториев и конфигурацию пакета Export.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/export.php', 'export');

        $this->app->bind(OrderExportRepositoryInterface::class, OrderExportRepository::class);
    }

    /**
     * Регистрирует слушателей событий пакета Export.
     */
    public function boot(): void
    {
        Event::listen(OrderConfirmed::class, ExportOrderListener::class);
    }
}
