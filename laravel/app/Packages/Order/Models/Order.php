<?php

declare(strict_types=1);

namespace App\Packages\Order\Models;

use App\Packages\Customer\Models\Customer;
use App\Packages\Export\Models\OrderExport;
use App\Packages\Order\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Модель заказа.
 *
 * @property int $id Идентификатор заказа
 * @property int $customer_id Идентификатор клиента
 * @property OrderStatus $status Статус заказа
 * @property string $total_amount Сумма заказа
 * @property Carbon|null $confirmed_at Дата подтверждения
 * @property Carbon|null $shipped_at Дата отгрузки
 * @property Carbon $created_at Дата создания
 * @property Carbon $updated_at Дата обновления
 *
 * @property-read Customer $customer Клиент
 * @property-read Collection<int, OrderItem> $items Позиции заказа
 * @property-read Collection<int, OrderExport> $exports Экспорты заказа
 *
 * @method static Builder|static byStatus(OrderStatus $status) Фильтрация по статусу
 * @method static Builder|static byCustomer(int $customerId) Фильтрация по клиенту
 * @method static Builder|static byDateRange(?string $from, ?string $to) Фильтрация по диапазону дат
 */
class Order extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'status',
        'total_amount',
        'confirmed_at',
        'shipped_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status'       => OrderStatus::class,
            'total_amount' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'shipped_at'   => 'datetime',
        ];
    }

    /**
     * Связь: клиент, оформивший заказ.
     *
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Связь: позиции заказа.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Связь: экспорты заказа.
     *
     * @return HasMany<OrderExport, $this>
     */
    public function exports(): HasMany
    {
        return $this->hasMany(OrderExport::class);
    }

    /**
     * Скоуп фильтрации по статусу.
     *
     * @param Builder<static> $query
     * @param OrderStatus $status
     * @return Builder<static>
     */
    public function scopeByStatus(Builder $query, OrderStatus $status): Builder
    {
        return $query->where('status', $status->value);
    }

    /**
     * Скоуп фильтрации по клиенту.
     *
     * @param Builder<static> $query
     * @param int $customerId
     * @return Builder<static>
     */
    public function scopeByCustomer(Builder $query, int $customerId): Builder
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Скоуп фильтрации по диапазону дат создания.
     *
     * @param Builder<static> $query
     * @param string|null $from
     * @param string|null $to
     * @return Builder<static>
     */
    public function scopeByDateRange(Builder $query, ?string $from, ?string $to): Builder
    {
        if ($from !== null) {
            $query->where('created_at', '>=', $from);
        }

        if ($to !== null) {
            $query->where('created_at', '<=', $to);
        }

        return $query;
    }

    /**
     * Создание экземпляра фабрики для модели.
     *
     * @return OrderFactory
     */
    protected static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
    }
}
