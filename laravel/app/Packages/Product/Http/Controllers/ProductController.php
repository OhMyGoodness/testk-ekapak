<?php

declare(strict_types=1);

namespace App\Packages\Product\Http\Controllers;

use App\Packages\Product\Dto\ProductFilterDto;
use App\Packages\Product\Http\Requests\GetProductsRequest;
use App\Packages\Product\Http\Resources\ProductCollection;
use App\Packages\Product\Services\ProductServiceInterface;
use App\Packages\Shared\Http\Controllers\Controller;
use OpenApi\Attributes as OA;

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
    #[OA\Get(
        path: '/products',
        summary: 'Список товаров',
        description: 'Возвращает пагинированный список товаров с возможностью фильтрации по категории и поиска по наименованию/артикулу.',
        tags: ['Товары'],
        parameters: [
            new OA\Parameter(name: 'category', in: 'query', description: 'Фильтр по категории', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'search', in: 'query', description: 'Поиск по наименованию или артикулу', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', description: 'Количество элементов на странице', required: false, schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)),
            new OA\Parameter(name: 'page', in: 'query', description: 'Номер страницы', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Список товаров', content: new OA\JsonContent(ref: '#/components/schemas/ProductCollection')),
            new OA\Response(response: 422, description: 'Ошибка валидации', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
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
