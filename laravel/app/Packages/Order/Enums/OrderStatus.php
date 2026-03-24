<?php

declare(strict_types=1);

namespace App\Packages\Order\Enums;

use OpenApi\Attributes as OA;

/**
 * Статусы заказа.
 */
#[OA\Schema(
    schema: 'OrderStatus',
    title: 'Статус заказа',
    description: 'Допустимые статусы заказа. Переходы: new→confirmed/cancelled, confirmed→processing/cancelled, processing→shipped, shipped→completed.',
    type: 'string',
    enum: ['new', 'confirmed', 'processing', 'shipped', 'completed', 'cancelled'],
)]
enum OrderStatus: string
{
    case New = 'new';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /**
     * Проверяет допустимость перехода в указанный статус.
     *
     * @param self $target Целевой статус.
     * @return bool
     */
    public function canTransitionTo(self $target): bool
    {
        return match($this) {
            self::New       => in_array($target, [self::Confirmed, self::Cancelled]),
            self::Confirmed => in_array($target, [self::Processing, self::Cancelled]),
            self::Processing => $target === self::Shipped,
            self::Shipped   => $target === self::Completed,
            default         => false,
        };
    }
}
