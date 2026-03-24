<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Packages\Product\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature-тесты API товаров.
 */
class ProductTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------------------------
    // Список товаров
    // ---------------------------------------------------------------------------

    /**
     * Тест: GET /api/v1/products возвращает пагинированный список с корректной структурой.
     */
    public function test_index_returns_paginated_product_list_with_correct_structure(): void
    {
        Product::factory()->count(5)->create();

        $response = $this->getJson('/api/v1/products', ['Accept' => 'application/json']);

        $response->assertStatus(200);

        // Проверяем структуру пагинации
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'sku', 'price', 'stock_quantity', 'category'],
            ],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta'  => ['current_page', 'from', 'last_page', 'per_page', 'to', 'total'],
        ]);

        // Количество элементов на странице не превышает per_page по умолчанию (15)
        $this->assertLessThanOrEqual(15, count($response->json('data')));

        // Общее количество совпадает с созданным
        $this->assertSame(5, $response->json('meta.total'));
    }

    /**
     * Тест: параметр per_page корректно ограничивает количество элементов на странице.
     */
    public function test_index_respects_per_page_parameter(): void
    {
        Product::factory()->count(10)->create();

        $response = $this->getJson('/api/v1/products?per_page=3', ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $this->assertCount(3, $response->json('data'));
        $this->assertSame(3, $response->json('meta.per_page'));
        $this->assertSame(10, $response->json('meta.total'));
    }

    // ---------------------------------------------------------------------------
    // Фильтр по категории
    // ---------------------------------------------------------------------------

    /**
     * Тест: фильтр ?category= возвращает только товары из указанной категории.
     */
    public function test_index_filters_products_by_category(): void
    {
        Product::factory()->count(3)->create(['category' => 'Двигатель']);
        Product::factory()->count(2)->create(['category' => 'Тормоза']);

        $response = $this->getJson('/api/v1/products?category=Двигатель', ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $this->assertCount(3, $response->json('data'));

        foreach ($response->json('data') as $product) {
            $this->assertSame('Двигатель', $product['category']);
        }
    }

    /**
     * Тест: фильтр по несуществующей категории возвращает пустой список.
     */
    public function test_index_returns_empty_list_for_unknown_category(): void
    {
        Product::factory()->count(3)->create(['category' => 'Двигатель']);

        $response = $this->getJson('/api/v1/products?category=НесуществующаяКатегория', ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $this->assertCount(0, $response->json('data'));
        $this->assertSame(0, $response->json('meta.total'));
    }

    // ---------------------------------------------------------------------------
    // Поиск по name
    // ---------------------------------------------------------------------------

    /**
     * Тест: параметр ?search= выполняет поиск по названию товара (без учёта регистра).
     */
    public function test_index_searches_products_by_name(): void
    {
        Product::factory()->create(['name' => 'Масляный фильтр', 'sku' => 'PRD-00001']);
        Product::factory()->create(['name' => 'Воздушный фильтр', 'sku' => 'PRD-00002']);
        Product::factory()->create(['name' => 'Тормозной диск', 'sku' => 'PRD-00003']);

        $response = $this->getJson('/api/v1/products?search=фильтр', ['Accept' => 'application/json']);

        $response->assertStatus(200);

        // Должны вернуться оба товара, содержащих «фильтр» в названии
        $this->assertCount(2, $response->json('data'));

        $names = array_column($response->json('data'), 'name');
        $this->assertContains('Масляный фильтр', $names);
        $this->assertContains('Воздушный фильтр', $names);
    }

    /**
     * Тест: поиск по частичному совпадению в верхнем регистре работает корректно (ILIKE).
     */
    public function test_index_search_is_case_insensitive(): void
    {
        Product::factory()->create(['name' => 'Масляный фильтр', 'sku' => 'PRD-00011']);
        Product::factory()->create(['name' => 'Тормозной диск', 'sku' => 'PRD-00012']);

        $response = $this->getJson('/api/v1/products?search=МАСЛЯНЫЙ', ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertSame('Масляный фильтр', $response->json('data.0.name'));
    }

    /**
     * Тест: поиск по артикулу (SKU) возвращает нужный товар.
     */
    public function test_index_searches_products_by_sku(): void
    {
        Product::factory()->create(['name' => 'Генератор', 'sku' => 'GEN-99999']);
        Product::factory()->create(['name' => 'Стартер', 'sku' => 'STR-11111']);

        $response = $this->getJson('/api/v1/products?search=GEN-99999', ['Accept' => 'application/json']);

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
        $this->assertSame('GEN-99999', $response->json('data.0.sku'));
    }
}
