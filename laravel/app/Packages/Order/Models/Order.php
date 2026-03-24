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
use OpenApi\Attributes as OA;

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
#[OA\Schema(
    schema: 'Order',
    title: 'Заказ',
    description: 'Модель заказа',
    properties: [
        new OA\Property(property: 'id', type: 'integer', description: 'Идентификатор заказа', example: 1),
        new OA\Property(property: 'customer_id', type: 'integer', description: 'Идентификатор клиента', example: 1),
        new OA\Property(property: 'status', ref: '#/components/schemas/OrderStatus', description: 'Статус заказа'),
        new OA\Property(property: 'total_amount', type: 'string', description: 'Общая сумма заказа', example: '4500.00'),
        new OA\Property(property: 'confirmed_at', type: 'string', format: 'date-time', description: 'Дата подтверждения', nullable: true, example: '2026-03-24T12:00:00.000000Z'),
        new OA\Property(property: 'shipped_at', type: 'string', format: 'date-time', description: 'Дата отправки', nullable: true, example: null),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', description: 'Дата создания', example: '2026-03-24T10:00:00.000000Z'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', description: 'Дата обновления', example: '2026-03-24T10:00:00.000000Z'),
    ],
)]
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
