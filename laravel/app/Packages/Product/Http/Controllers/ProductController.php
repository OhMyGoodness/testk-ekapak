<?php

declare(strict_types=1);

namespace App\Packages\Product\Http\Controllers;

use App\Packages\Product\Dto\ProductFilterDto;
use App\Packages\Product\Http\Requests\GetProductsRequest;
use App\Packages\Product\Http\Resources\ProductCollection;
use App\Packages\Product\Services\ProductServiceInterface;
use App\Packages\Shared\Http\Controllers\Controller;

/**
 * Контроллер управления товарами.
 */
class ProductController extends Controller
{
    /**
     * @param ProductServiceInterface $productService Сервис товаров.
     */
    public function __construct(
        private readonly ProductServiceInterface $productService,
    ) {}

    /**
     * Возвращает список товаров с пагинацией.
     *
     * @param GetProductsRequest $request Запрос с фильтрами.
     * @return ProductCollection
     */
    public function index(GetProductsRequest $request): ProductCollection
    {
        $filter = new ProductFilterDto(
            category: $request->validated('category'),
            search: $request->validated('search'),
            perPage: (int) ($request->validated('per_page') ?? 15),
        );

        return new ProductCollection($this->productService->getList($filter));
    }
}
