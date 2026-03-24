<?php

declare(strict_types=1);

namespace App\Packages\Export\Models;

use App\Packages\Export\Enums\OrderExportStatus;
use App\Packages\Order\Models\Order;
use Database\Factories\OrderExportFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Модель экспорта заказа.
 *
 * @property int $id Идентификатор экспорта
 * @property int $order_id Идентификатор заказа
 * @property OrderExportStatus $status Статус экспорта
 * @property int $attempts Количество попыток
 * @property string|null $last_error Последняя ошибка
 * @property Carbon|null $exported_at Дата экспорта
 * @property Carbon $created_at Дата создания
 * @property Carbon $updated_at Дата обновления
 *
 * @property-read Order $order Заказ
 */
class OrderExport extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'status',
        'attempts',
        'last_error',
        'exported_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status'      => OrderExportStatus::class,
            'exported_at' => 'datetime',
            'attempts'    => 'integer',
        ];
    }

    /**
     * Связь: заказ, к которому относится экспорт.
     *
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Создание экземпляра фабрики для модели.
     *
     * @return OrderExportFactory
     */
    protected static function newFactory(): OrderExportFactory
    {
        return OrderExportFactory::new();
    }
}
