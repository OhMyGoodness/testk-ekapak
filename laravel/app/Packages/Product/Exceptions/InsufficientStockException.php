<?php

declare(strict_types=1);

namespace App\Packages\Product\Exceptions;

use DomainException;

/**
 * Исключение: недостаточно товара на складе.
 */
class InsufficientStockException extends DomainException
{
    /**
     * @param int $productId Идентификатор товара.
     * @param int $requestedQuantity Запрошенное количество.
     */
    public function __construct(int $productId, int $requestedQuantity)
    {
        parent::__construct(
            "Недостаточно товара (id={$productId}) на складе. Запрошено: {$requestedQuantity}."
        );
    }
}
