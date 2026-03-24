<?php

declare(strict_types=1);

namespace App\Packages\Product\Repositories;

use App\Packages\Product\Dto\ProductFilterDto;
use App\Packages\Product\Exceptions\InsufficientStockException;
use App\Packages\Product\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

/**
 * Декоратор репозитория товаров с кешированием через Redis.
 * Оборачивает ProductRepository, добавляя прозрачное кеширование getList()
 * и инвалидацию кеша при изменении остатков.
 */
class CachedProductRepository implements ProductRepositoryInterface
{
    /**
     * Время жизни кеша в секундах.
     */
    private const CACHE_TTL = 60;

    /**
     * Тег кеша для списков товаров.
     */
    private const CACHE_TAG = 'products';

    /**
     * @param ProductRepository $inner Внутренний репозиторий товаров.
     */
    public function __construct(
        private readonly ProductRepository $inner,
    ) {}

    /**
     * Возвращает постраничный список товаров по фильтрам.
     * Результат кешируется в Redis на 60 секунд.
     *
     * @param ProductFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(ProductFilterDto $filter): LengthAwarePaginator
    {
        $cacheKey = sprintf(
            'products_list_%s_%s_%d_%d',
            $filter->category ?? 'all',
            $filter->search ?? 'all',
            $filter->page,
            $filter->perPage,
        );

        return Cache::tags([self::CACHE_TAG])->remember(
            $cacheKey,
            self::CACHE_TTL,
            fn (): LengthAwarePaginator => $this->inner->getList($filter),
        );
    }

    /**
     * Уменьшает остаток товара на складе и инвалидирует кеш списка товаров.
     *
     * @param int $productId Идентификатор товара.
     * @param int $quantity Количество для списания.
     * @return void
     *
     * @throws InsufficientStockException Если товара недостаточно на складе.
     */
    public function decrementStock(int $productId, int $quantity): void
    {
        $this->inner->decrementStock($productId, $quantity);
        $this->clearListCache();
    }

    /**
     * Возвращает товар по идентификатору или бросает исключение.
     *
     * @param int $id Идентификатор товара.
     * @return Product
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если товар не найден.
     */
    public function findOrFail(int $id): Product
    {
        return $this->inner->findOrFail($id);
    }

    /**
     * Инвалидирует кеш списка товаров по тегу.
     *
     * @return void
     */
    private function clearListCache(): void
    {
        Cache::tags([self::CACHE_TAG])->flush();
    }
}
