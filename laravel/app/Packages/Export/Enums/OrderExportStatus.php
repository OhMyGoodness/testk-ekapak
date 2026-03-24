<?php

declare(strict_types=1);

namespace App\Packages\Export\Enums;

/**
 * Статусы экспорта заказа.
 */
enum OrderExportStatus: string
{
    case Pending = 'pending';
    case Success = 'success';
    case Failed  = 'failed';
}
