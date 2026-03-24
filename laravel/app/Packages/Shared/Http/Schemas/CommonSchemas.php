<?php

declare(strict_types=1);

namespace App\Packages\Shared\Http\Schemas;

use OpenApi\Attributes as OA;

/**
 * Общие схемы для Swagger-документации.
 */
#[OA\Schema(
    schema: 'PaginationLinks',
    title: 'Ссылки пагинации',
    properties: [
        new OA\Property(property: 'first', type: 'string', description: 'Ссылка на первую страницу', nullable: true),
        new OA\Property(property: 'last', type: 'string', description: 'Ссылка на последнюю страницу', nullable: true),
        new OA\Property(property: 'prev', type: 'string', description: 'Ссылка на предыдущую страницу', nullable: true),
        new OA\Property(property: 'next', type: 'string', description: 'Ссылка на следующую страницу', nullable: true),
    ],
)]
#[OA\Schema(
    schema: 'PaginationMeta',
    title: 'Метаданные пагинации',
    properties: [
        new OA\Property(property: 'current_page', type: 'integer', description: 'Текущая страница', example: 1),
        new OA\Property(property: 'from', type: 'integer', description: 'Номер первого элемента на странице', nullable: true, example: 1),
        new OA\Property(property: 'last_page', type: 'integer', description: 'Номер последней страницы', example: 3),
        new OA\Property(property: 'per_page', type: 'integer', description: 'Количество элементов на странице', example: 15),
        new OA\Property(property: 'to', type: 'integer', description: 'Номер последнего элемента на странице', nullable: true, example: 15),
        new OA\Property(property: 'total', type: 'integer', description: 'Общее количество элементов', example: 42),
    ],
)]
#[OA\Schema(
    schema: 'ValidationError',
    title: 'Ошибка валидации',
    description: 'Ответ при ошибке валидации (422)',
    properties: [
        new OA\Property(property: 'message', type: 'string', description: 'Сообщение об ошибке', example: 'Переданные данные не прошли валидацию.'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            description: 'Ошибки по полям',
            additionalProperties: new OA\AdditionalProperties(
                type: 'array',
                items: new OA\Items(type: 'string'),
            ),
        ),
    ],
)]
#[OA\Schema(
    schema: 'NotFoundError',
    title: 'Ресурс не найден',
    description: 'Ответ при отсутствии ресурса (404)',
    properties: [
        new OA\Property(property: 'message', type: 'string', description: 'Сообщение об ошибке', example: 'Ресурс не найден.'),
    ],
)]
class CommonSchemas
{
}
