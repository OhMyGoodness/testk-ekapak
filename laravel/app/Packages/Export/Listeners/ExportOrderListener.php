<?php

declare(strict_types=1);

namespace App\Packages\Export\Listeners;

use App\Packages\Export\Enums\OrderExportStatus;
use App\Packages\Export\Jobs\ExportOrderJob;
use App\Packages\Export\Repositories\OrderExportRepositoryInterface;
use App\Packages\Order\Events\OrderConfirmed;

/**
 * Слушатель события подтверждения заказа.
 *
 * Создаёт запись экспорта и диспатчит джобу ExportOrderJob.
 */
class ExportOrderListener
{
    /**
     * Создание экземпляра слушателя.
     *
     * @param OrderExportRepositoryInterface $exportRepository Репозиторий экспортов.
     */
    public function __construct(
        private readonly OrderExportRepositoryInterface $exportRepository,
    ) {}

    /**
     * Обработка события подтверждения заказа.
     *
     * @param OrderConfirmed $event Событие подтверждения.
     */
    public function handle(OrderConfirmed $event): void
    {
        $export = $this->exportRepository->create([
            'order_id' => $event->order->id,
            'status'   => OrderExportStatus::Pending->value,
            'attempts' => 0,
        ]);

        ExportOrderJob::dispatch($event->order->id, $export->id);
    }
}
