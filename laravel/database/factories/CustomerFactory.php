<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Packages\Customer\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика для модели клиента.
 *
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Класс модели, создаваемый фабрикой.
     *
     * @var class-string<Customer>
     */
    protected $model = Customer::class;

    /**
     * Определение состояния модели по умолчанию.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'  => fake('ru_RU')->name(),
            'email' => fake('ru_RU')->unique()->safeEmail(),
            'phone' => fake('ru_RU')->phoneNumber(),
        ];
    }
}
