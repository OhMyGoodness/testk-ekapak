<?php

declare(strict_types=1);

namespace App\Packages\Export\Jobs;

use App\Packages\Export\Enums\OrderExportStatus;
use App\Packages\Export\Repositories\OrderExportRepositoryInterface;
use App\Packages\Order\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

/**
 * Джоба экспорта заказа во внешнюю систему.
 *
 * Отправляет данные заказа по HTTP и отслеживает статус экспорта.
 */
class ExportOrderJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Количество попыток выполнения джобы.
     *
     * @var int
     */
    public int $tries = 3;

    /**
     * Задержки между попытками (в секундах).
     *
     * @var list<int>
     */
    public array $backoff = [10, 30, 60];

    /**
     * Создание экземпляра джобы.
     *
     * @param Order $order Заказ для экспорта.
     * @param int $exportId Идентификатор записи экспорта.
     */
    public function __construct(
        private readonly Order $order,
        private readonly int $exportId,
    ) {
        $this->onQueue('exports');
    }

    /**
     * Выполнение джобы.
     *
     * @param OrderExportRepositoryInterface $exportRepository Репозиторий экспортов.
     *
     * @throws \Throwable При ошибке HTTP-запроса (для повторной попытки).
     */
    public function handle(OrderExportRepositoryInterface $exportRepository): void
    {
        $order = $this->order->loadMissing(['items.product']);

        $payload = [
            'id'           => $order->id,
            'status'       => $order->status->value,
            'total_amount' => $order->total_amount,
            'items'        => $order->items->map(fn ($item) => [
                'product_id'   => $item->product_id,
                'product_name' => $item->product->name,
                'quantity'     => $item->quantity,
                'unit_price'   => $item->unit_price,
                'total_price'  => $item->total_price,
            ])->toArray(),
        ];

        $url = config('export.url');

        try {
            $response = Http::timeout(30)->post($url, $payload);
            $response->throw();

            $exportRepository->updateStatus($this->exportId, OrderExportStatus::Success->value, [
                'exported_at' => now(),
                'attempts'    => $this->attempts(),
            ]);
        } catch (\Throwable $e) {
            $exportRepository->updateStatus($this->exportId, OrderExportStatus::Failed->value, [
                'last_error' => $e->getMessage(),
                'attempts'   => $this->attempts(),
            ]);

            throw $e;
        }
    }
}
