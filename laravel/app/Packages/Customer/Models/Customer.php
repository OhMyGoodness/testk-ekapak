<?php

declare(strict_types=1);

namespace App\Packages\Customer\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель клиента.
 *
 * @property int $id Идентификатор клиента
 * @property string $name Имя клиента
 * @property string $email Email клиента
 * @property string|null $phone Телефон клиента
 * @property \Illuminate\Support\Carbon $created_at Дата создания
 * @property \Illuminate\Support\Carbon $updated_at Дата обновления
 */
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
     * @return HasMany<\App\Packages\Order\Models\Order>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(\App\Packages\Order\Models\Order::class);
    }

    /**
     * @return \Database\Factories\CustomerFactory
     */
    protected static function newFactory(): \Database\Factories\CustomerFactory
    {
        return \Database\Factories\CustomerFactory::new();
    }
}
