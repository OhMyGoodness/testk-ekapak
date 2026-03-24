<?php

declare(strict_types=1);

namespace App\Packages\Export\Models;

use App\Packages\Export\Enums\OrderExportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Модель экспорта заказа.
 *
 * @property int $id Идентификатор экспорта
 * @property int $order_id Идентификатор заказа
 * @property OrderExportStatus $status Статус экспорта
 * @property int $attempts Количество попыток
 * @property string|null $last_error Последняя ошибка
 * @property \Illuminate\Support\Carbon|null $exported_at Дата экспорта
 * @property \Illuminate\Support\Carbon $created_at Дата создания
 * @property \Illuminate\Support\Carbon $updated_at Дата обновления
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
     * @return BelongsTo<\App\Packages\Order\Models\Order, static>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(\App\Packages\Order\Models\Order::class);
    }

    /**
     * @return \Database\Factories\OrderExportFactory
     */
    protected static function newFactory(): \Database\Factories\OrderExportFactory
    {
        return \Database\Factories\OrderExportFactory::new();
    }
}
