<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Packages\Order\Enums\OrderStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Unit-тест переходов между статусами заказа.
 *
 * Проверяет метод canTransitionTo для всех допустимых
 * и недопустимых комбинаций статусов.
 */
class OrderStatusTest extends TestCase
{
    // ------------------------------------------------------------------ new

    /**
     * Переход new → confirmed разрешён.
     */
    public function test_new_can_transition_to_confirmed(): void
    {
        $this->assertTrue(OrderStatus::New->canTransitionTo(OrderStatus::Confirmed));
    }

    /**
     * Переход new → cancelled разрешён.
     */
    public function test_new_can_transition_to_cancelled(): void
    {
        $this->assertTrue(OrderStatus::New->canTransitionTo(OrderStatus::Cancelled));
    }

    /**
     * Переход new → processing запрещён.
     */
    public function test_new_cannot_transition_to_processing(): void
    {
        $this->assertFalse(OrderStatus::New->canTransitionTo(OrderStatus::Processing));
    }

    /**
     * Переход new → shipped запрещён.
     */
    public function test_new_cannot_transition_to_shipped(): void
    {
        $this->assertFalse(OrderStatus::New->canTransitionTo(OrderStatus::Shipped));
    }

    // -------------------------------------------------------------- confirmed

    /**
     * Переход confirmed → processing разрешён.
     */
    public function test_confirmed_can_transition_to_processing(): void
    {
        $this->assertTrue(OrderStatus::Confirmed->canTransitionTo(OrderStatus::Processing));
    }

    /**
     * Переход confirmed → cancelled разрешён.
     */
    public function test_confirmed_can_transition_to_cancelled(): void
    {
        $this->assertTrue(OrderStatus::Confirmed->canTransitionTo(OrderStatus::Cancelled));
    }

    /**
     * Переход confirmed → shipped запрещён.
     */
    public function test_confirmed_cannot_transition_to_shipped(): void
    {
        $this->assertFalse(OrderStatus::Confirmed->canTransitionTo(OrderStatus::Shipped));
    }

    // ------------------------------------------------------------- processing

    /**
     * Переход processing → shipped разрешён.
     */
    public function test_processing_can_transition_to_shipped(): void
    {
        $this->assertTrue(OrderStatus::Processing->canTransitionTo(OrderStatus::Shipped));
    }

    /**
     * Переход processing → completed запрещён.
     */
    public function test_processing_cannot_transition_to_completed(): void
    {
        $this->assertFalse(OrderStatus::Processing->canTransitionTo(OrderStatus::Completed));
    }

    // --------------------------------------------------------------- shipped

    /**
     * Переход shipped → completed разрешён.
     */
    public function test_shipped_can_transition_to_completed(): void
    {
        $this->assertTrue(OrderStatus::Shipped->canTransitionTo(OrderStatus::Completed));
    }

    /**
     * Переход shipped → new запрещён.
     */
    public function test_shipped_cannot_transition_to_new(): void
    {
        $this->assertFalse(OrderStatus::Shipped->canTransitionTo(OrderStatus::New));
    }

    // ------------------------------------------------------------- completed

    /**
     * Из статуса completed любой переход запрещён.
     */
    #[DataProvider('completedTransitionsProvider')]
    public function test_completed_cannot_transition_to_any(OrderStatus $target): void
    {
        $this->assertFalse(OrderStatus::Completed->canTransitionTo($target));
    }

    /**
     * Набор данных: все статусы для проверки completed.
     *
     * @return array<string, array{OrderStatus}>
     */
    public static function completedTransitionsProvider(): array
    {
        return [
            'completed → new'        => [OrderStatus::New],
            'completed → confirmed'  => [OrderStatus::Confirmed],
            'completed → processing' => [OrderStatus::Processing],
            'completed → shipped'    => [OrderStatus::Shipped],
            'completed → completed'  => [OrderStatus::Completed],
            'completed → cancelled'  => [OrderStatus::Cancelled],
        ];
    }

    // -------------------------------------------------------------- cancelled

    /**
     * Из статуса cancelled любой переход запрещён.
     */
    #[DataProvider('cancelledTransitionsProvider')]
    public function test_cancelled_cannot_transition_to_any(OrderStatus $target): void
    {
        $this->assertFalse(OrderStatus::Cancelled->canTransitionTo($target));
    }

    /**
     * Набор данных: все статусы для проверки cancelled.
     *
     * @return array<string, array{OrderStatus}>
     */
    public static function cancelledTransitionsProvider(): array
    {
        return [
            'cancelled → new'        => [OrderStatus::New],
            'cancelled → confirmed'  => [OrderStatus::Confirmed],
            'cancelled → processing' => [OrderStatus::Processing],
            'cancelled → shipped'    => [OrderStatus::Shipped],
            'cancelled → completed'  => [OrderStatus::Completed],
            'cancelled → cancelled'  => [OrderStatus::Cancelled],
        ];
    }
}
