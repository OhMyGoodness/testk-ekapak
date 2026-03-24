<?php

declare(strict_types=1);

namespace App\Packages\Product\Repositories;

use App\Packages\Product\Dto\ProductFilterDto;
use App\Packages\Product\Exceptions\InsufficientStockException;
use App\Packages\Product\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Репозиторий товаров.
 * Выполняет Eloquent-запросы без кеширования.
 */
class ProductRepository implements ProductRepositoryInterface
{
    /**
     * Возвращает постраничный список товаров по фильтрам.
     *
     * @param ProductFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(ProductFilterDto $filter): LengthAwarePaginator
    {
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
    }

    /**
     * Уменьшает остаток товара на складе.
     * Если товара недостаточно — бросает InsufficientStockException.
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
            ->update(['stock_quantity' => DB::raw("stock_quantity - {$quantity}")]);

        if ($affected === 0) {
            throw new InsufficientStockException($productId, $quantity);
        }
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
}
