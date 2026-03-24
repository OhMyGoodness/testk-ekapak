<?php

declare(strict_types=1);

namespace App\Packages\Export\Repositories;

use App\Packages\Export\Models\OrderExport;

/**
 * Репозиторий экспортов заказов.
 */
class OrderExportRepository implements OrderExportRepositoryInterface
{
    /**
     * Создаёт запись экспорта заказа.
     *
     * @param array<string, mixed> $attributes Атрибуты экспорта.
     * @return OrderExport
     */
    public function create(array $attributes): OrderExport
    {
        return OrderExport::create($attributes);
    }

    /**
     * Обновляет статус экспорта и дополнительные поля.
     *
     * @param int $id Идентификатор экспорта.
     * @param string $status Новый статус.
     * @param array<string, mixed> $extra Дополнительные поля.
     * @return OrderExport
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если запись экспорта не найдена.
     */
    public function updateStatus(int $id, string $status, array $extra = []): OrderExport
    {
        $export = OrderExport::findOrFail($id);
        $export->update(array_merge(['status' => $status], $extra));

        return $export;
    }
}
