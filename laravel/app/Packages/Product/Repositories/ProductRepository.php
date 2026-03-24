<?php

declare(strict_types=1);

namespace App\Packages\Product\Repositories;

use App\Packages\Product\Dto\ProductFilterDto;
use App\Packages\Product\Exceptions\InsufficientStockException;
use App\Packages\Product\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

/**
 * Репозиторий товаров.
 */
class ProductRepository implements ProductRepositoryInterface
{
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

        return Cache::tags(['products'])->remember($cacheKey, 60, function () use ($filter): LengthAwarePaginator {
            $query = Product::query();

            if ($filter->category !== null) {
                $query->byCategory($filter->category);
            }

            if ($filter->search !== null) {
                $query->search($filter->search);
            }

            return $query->paginate(
                perPage: $filter->perPage,
                page: $filter->page,
            );
        });
    }

    /**
     * Уменьшает остаток товара на складе.
     * Если товара недостаточно — бросает InsufficientStockException.
     * После успешного списания очищает кеш списка товаров.
     *
     * @param int $productId Идентификатор товара.
     * @param int $quantity Количество для списания.
     * @return void
     *
     * @throws InsufficientStockException
     */
    public function decrementStock(int $productId, int $quantity): void
    {
        $affected = Product::where('id', $productId)
            ->where('stock_quantity', '>=', $quantity)
            ->update(['stock_quantity' => \Illuminate\Support\Facades\DB::raw("stock_quantity - {$quantity}")]);

        if ($affected === 0) {
            throw new InsufficientStockException($productId, $quantity);
        }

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
        return Product::findOrFail($id);
    }

    /**
     * Очищает кеш списка товаров по тегу products.
     *
     * @return void
     */
    public function clearListCache(): void
    {
        Cache::tags(['products'])->flush();
    }
}
