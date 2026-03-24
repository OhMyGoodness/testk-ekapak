<?php

declare(strict_types=1);

namespace App\Packages\Product\Dto;

/**
 * DTO для фильтрации списка товаров.
 */
final readonly class ProductFilterDto
{
    /**
     * @param string|null $category Категория для фильтрации.
     * @param string|null $search Строка поиска по названию или артикулу.
     * @param int $page Номер страницы.
     * @param int $perPage Количество элементов на странице.
     */
    public function __construct(
        public ?string $category = null,
        public ?string $search = null,
        public int $page = 1,
        public int $perPage = 15,
    ) {}
}
