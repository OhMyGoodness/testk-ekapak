<?php

declare(strict_types=1);

namespace App\Packages\Shared\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use OpenApi\Attributes as OA;

/**
 * Базовый API-контроллер для всех пакетов.
 */
#[OA\Info(
    version: '1.0.0',
    title: 'API сервиса управления заказами',
    description: 'REST API для управления товарами, заказами и клиентами',
)]
#[OA\Server(
    url: '/api/v1',
    description: 'Основной сервер API',
)]
abstract class Controller extends BaseController
{
}
