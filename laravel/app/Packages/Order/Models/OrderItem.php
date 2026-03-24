<?php

declare(strict_types=1);

namespace App\Packages\Order\Models;

use App\Packages\Product\Models\Product;
use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use OpenApi\Attributes as OA;

/**
 * Модель позиции заказа.
 *
 * @property int $id Идентификатор позиции
 * @property int $order_id Идентификатор заказа
 * @property int $product_id Идентификатор товара
 * @property int $quantity Количество
 * @property string $unit_price Цена за единицу
 * @property string $total_price Общая стоимость позиции
 * @property Carbon $created_at Дата создания
 * @property Carbon $updated_at Дата обновления
 *
 * @property-read Order $order Заказ
 * @property-read Product $product Товар
 */
#[OA\Schema(
    schema: 'OrderItem',
    title: 'Позиция заказа',
    description: 'Модель позиции заказа',
    properties: [
        new OA\Property(property: 'id', type: 'integer', description: 'Идентификатор позиции', example: 1),
        new OA\Property(property: 'order_id', type: 'integer', description: 'Идентификатор заказа', example: 1),
        new OA\Property(property: 'product_id', type: 'integer', description: 'Идентификатор товара', example: 5),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Количество', example: 2),
        new OA\Property(property: 'unit_price', type: 'string', description: 'Цена за единицу', example: '450.00'),
        new OA\Property(property: 'total_price', type: 'string', description: 'Общая стоимость позиции', example: '900.00'),
    ],
)]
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
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Связь: товар в позиции заказа.
     *
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Создание экземпляра фабрики для модели.
     *
     * @return OrderItemFactory
     */
    protected static function newFactory(): OrderItemFactory
    {
        return OrderItemFactory::new();
    }
}
