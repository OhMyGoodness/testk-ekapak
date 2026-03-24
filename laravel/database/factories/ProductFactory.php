<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Packages\Product\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для модели товара.
 *
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Класс модели, создаваемый фабрикой.
     *
     * @var class-string<Product>
     */
    protected $model = Product::class;

    /**
     * Определение состояния модели по умолчанию.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'           => fake()->randomElement([
                'Поршень двигателя',
                'Коленвал',
                'Масляный фильтр',
                'Тормозной диск',
                'Амортизатор передний',
                'Свеча зажигания',
                'Радиатор охлаждения',
                'Ремень ГРМ',
                'Шаровая опора',
                'Генератор',
                'Стартер',
                'Топливный насос',
                'Воздушный фильтр',
                'Тормозные колодки',
                'Подшипник ступицы',
                'Рулевая рейка',
                'Катализатор',
                'Прокладка ГБЦ',
                'Сайлентблок',
                'Датчик кислорода',
            ]),
            'sku'            => 'PRD-' . fake()->unique()->numerify('#####'),
            'price'          => fake()->randomFloat(2, 500, 50000),
            'stock_quantity' => fake()->numberBetween(0, 100),
            'category'       => fake()->randomElement(['Двигатель', 'Тормоза', 'Подвеска', 'Электрика', 'Фильтры']),
        ];
    }
}
