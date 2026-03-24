<?php

declare(strict_types=1);

namespace App\Packages\Product\Services;

use App\Packages\Product\Dto\ProductFilterDto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Интерфейс сервиса товаров.
 */
interface ProductServiceInterface
{
    /**
     * Возвращает постраничный список товаров по фильтрам.
     *
     * @param ProductFilterDto $filter Параметры фильтрации.
     * @return LengthAwarePaginator
     */
    public function getList(ProductFilterDto $filter): LengthAwarePaginator;
}
