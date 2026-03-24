<?php

declare(strict_types=1);

namespace App\Packages\Product\Services;

use App\Packages\Product\Dto\ProductFilterDto;
use App\Packages\Product\Repositories\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Сервис товаров.
 */
class ProductService implements ProductServiceInterface
{
    /**
     * @param ProductRepositoryInterface $productRepository Репозиторий товаров.
     */
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {}

    /**
     * Возвращает постраничный список товаров по фильтрам.
     *
     * @param ProductFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(ProductFilterDto $filter): LengthAwarePaginator
    {
        return $this->productRepository->getList($filter);
    }
}
