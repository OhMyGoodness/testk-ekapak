<?php

declare(strict_types=1);

namespace App\Packages\Product\Repositories;

use App\Packages\Product\Dto\ProductFilterDto;
use App\Packages\Product\Exceptions\InsufficientStockException;
use App\Packages\Product\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Интерфейс репозитория товаров.
 */
interface ProductRepositoryInterface
{
    /**
     * Возвращает постраничный список товаров по фильтрам.
     *
     * @param ProductFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(ProductFilterDto $filter): LengthAwarePaginator;

    /**
     * Уменьшает остаток товара на складе.
     *
     * @param int $productId Идентификатор товара.
     * @param int $quantity Количество для списания.
     * @return void
     *
     * @throws InsufficientStockException Если товара недостаточно на складе.
     */
    public function decrementStock(int $productId, int $quantity): void;

    /**
     * Возвращает товар по идентификатору или бросает исключение.
     *
     * @param int $id Идентификатор товара.
     * @return Product
     *
     * @throws ModelNotFoundException Если товар не найден.
     */
    public function findOrFail(int $id): Product;

    /**
     * Очищает кеш списка товаров.
     *
     * @return void
     */
    public function clearListCache(): void;
}
