<?php

declare(strict_types=1);

namespace App\Packages\Order\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Модель позиции заказа.
 *
 * @property int $id Идентификатор позиции
 * @property int $order_id Идентификатор заказа
 * @property int $product_id Идентификатор товара
 * @property int $quantity Количество
 * @property string $unit_price Цена за единицу
 * @property string $total_price Общая стоимость позиции
 * @property \Illuminate\Support\Carbon $created_at Дата создания
 * @property \Illuminate\Support\Carbon $updated_at Дата обновления
 */
class OrderItem extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit_price'  => 'decimal:2',
            'total_price' => 'decimal:2',
            'quantity'    => 'integer',
        ];
    }

    /**
     * Связь: заказ, к которому относится позиция.
     *
     * @return BelongsTo<Order, static>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Связь: товар в позиции заказа.
     *
     * @return BelongsTo<\App\Packages\Product\Models\Product, static>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(\App\Packages\Product\Models\Product::class);
    }

    /**
     * @return \Database\Factories\OrderItemFactory
     */
    protected static function newFactory(): \Database\Factories\OrderItemFactory
    {
        return \Database\Factories\OrderItemFactory::new();
    }
}
