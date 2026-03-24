<?php

declare(strict_types=1);

namespace App\Packages\Product\Models;

use App\Packages\Order\Models\OrderItem;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Модель товара.
 *
 * @property int $id Идентификатор товара
 * @property string $name Название товара
 * @property string $sku Артикул
 * @property string $price Цена
 * @property int $stock_quantity Количество на складе
 * @property string $category Категория
 * @property Carbon $created_at Дата создания
 * @property Carbon $updated_at Дата обновления
 *
 * @property-read Collection<int, OrderItem> $orderItems Позиции заказов
 *
 * @method static Builder|static byCategory(string $category) Фильтрация по категории
 * @method static Builder|static search(string $search) Поиск по названию и артикулу
 */
class Product extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'sku',
        'price',
        'stock_quantity',
        'category',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price'          => 'decimal:2',
            'stock_quantity' => 'integer',
        ];
    }

    /**
     * Связь: позиции заказов, содержащие данный товар.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Скоуп фильтрации по категории.
     *
     * @param Builder<static> $query
     * @param string $category
     * @return Builder<static>
     */
    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Скоуп поиска по названию и артикулу.
     *
     * @param Builder<static> $query
     * @param string $search
     * @return Builder<static>
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search): void {
            $q->whereRaw('name ILIKE ?', ["%{$search}%"])
              ->orWhereRaw('sku ILIKE ?', ["%{$search}%"]);
        });
    }

    /**
     * Создание экземпляра фабрики для модели.
     *
     * @return ProductFactory
     */
    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }
}
