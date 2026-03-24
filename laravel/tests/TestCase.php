<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Базовый класс тестов.
 *
 * Содержит защиту от запуска тестов в продуктовом окружении.
 */
abstract class TestCase extends BaseTestCase
{
    /**
     * Инициализация тестового окружения.
     * Проверяет что тесты запускаются только в testing-среде.
     */
    protected function setUp(): void
    {
        parent::setUp();

        if (app()->environment('production')) {
            $this->fail('Тесты не могут выполняться в продуктовом окружении!');
        }
    }
}
