<?php

declare(strict_types=1);

namespace App\Packages\Export\Jobs;

use App\Packages\Export\Enums\OrderExportStatus;
use App\Packages\Export\Repositories\OrderExportRepositoryInterface;
use App\Packages\Order\Models\Order;
use App\Packages\Order\Repositories\OrderRepositoryInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Queue\InteractsWithQueue;

/**
 * Джоба экспорта заказа во внешнюю систему.
 *
 * Загружает заказ по ID, формирует payload и отправляет данные по HTTP.
 * Отслеживает статус экспорта через репозиторий.
 */
class ExportOrderJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;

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
     * @param int $orderId  Идентификатор заказа для экспорта.
     * @param int $exportId Идентификатор записи экспорта.
     */
    public function __construct(
        private readonly int $orderId,
        private readonly int $exportId,
    ) {
        $this->onQueue('exports');
    }

    /**
     * Выполнение джобы.
     *
     * @param OrderExportRepositoryInterface $exportRepository Репозиторий экспортов.
     * @param OrderRepositoryInterface       $orderRepository  Репозиторий заказов.
     * @param HttpFactory                    $http             HTTP-клиент.
     *
     * @throws \Throwable При ошибке HTTP-запроса (для повторной попытки).
     */
    public function handle(
        OrderExportRepositoryInterface $exportRepository,
        OrderRepositoryInterface $orderRepository,
        HttpFactory $http,
    ): void {
        $order = $orderRepository->getById($this->orderId);
        $order->loadMissing(['items.product']);

        $payload = $this->buildPayload($order);
        $url     = config('export.url');

        try {
            $response = $http->timeout(30)->post($url, $payload);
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

    /**
     * Формирует payload для HTTP-запроса на основе данных заказа.
     *
     * @param Order $order Загруженная модель заказа с позициями и товарами.
     * @return array<string, mixed>
     */
    private function buildPayload(Order $order): array
    {
        return [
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
    }
}
