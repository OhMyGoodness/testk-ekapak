<?php

declare(strict_types=1);

namespace App\Packages\Product\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель товара.
 *
 * @property int $id Идентификатор товара
 * @property string $name Название товара
 * @property string $sku Артикул
 * @property string $price Цена
 * @property int $stock_quantity Количество на складе
 * @property string $category Категория
 * @property \Illuminate\Support\Carbon $created_at Дата создания
 * @property \Illuminate\Support\Carbon $updated_at Дата обновления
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
     * @return HasMany<\App\Packages\Order\Models\OrderItem>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(\App\Packages\Order\Models\OrderItem::class);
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
     * @return \Database\Factories\ProductFactory
     */
    protected static function newFactory(): \Database\Factories\ProductFactory
    {
        return \Database\Factories\ProductFactory::new();
    }
}
