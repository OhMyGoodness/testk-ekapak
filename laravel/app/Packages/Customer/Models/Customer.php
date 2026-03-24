<?php

declare(strict_types=1);

namespace App\Packages\Customer\Models;

use App\Packages\Order\Models\Order;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use OpenApi\Attributes as OA;

/**
 * Модель клиента.
 *
 * @property int $id Идентификатор клиента
 * @property string $name Имя клиента
 * @property string $email Email клиента
 * @property string|null $phone Телефон клиента
 * @property Carbon $created_at Дата создания
 * @property Carbon $updated_at Дата обновления
 *
 * @property-read Collection<int, Order> $orders Заказы клиента
 */
#[OA\Schema(
    schema: 'Customer',
    title: 'Клиент',
    description: 'Модель клиента',
    properties: [
        new OA\Property(property: 'id', type: 'integer', description: 'Идентификатор клиента', example: 1),
        new OA\Property(property: 'name', type: 'string', description: 'Имя клиента', example: 'Иванов Иван Иванович'),
        new OA\Property(property: 'email', type: 'string', format: 'email', description: 'Электронная почта', example: 'ivanov@example.com'),
        new OA\Property(property: 'phone', type: 'string', description: 'Телефон', nullable: true, example: '+7 (999) 123-45-67'),
    ],
)]
class Customer extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    /**
     * Связь: заказы клиента.
     *
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Создание экземпляра фабрики для модели.
     *
     * @return CustomerFactory
     */
    protected static function newFactory(): CustomerFactory
    {
        return CustomerFactory::new();
    }
}
