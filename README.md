# Ekapak — API сервиса управления заказами

API-сервис для управления заказами автозапчастей. Построен на принципах DDD с модульной архитектурой пакетов.

## Стек технологий

- **PHP 8.4** + **Laravel 12**
- **MariaDB 11** — основная база данных
- **Redis 7** — кеширование, очереди, сессии
- **Docker** + **Docker Compose** — контейнеризация
- **Supervisor** — управление PHP-FPM и воркером очередей
- **Nginx** — веб-сервер

## Архитектура

Проект построен по принципам **DDD** (Domain-Driven Design). Доменная логика организована в автономные пакеты, каждый из которых содержит все свои слои:

```
app/Packages/
├── Shared/          # Общие абстракции (базовый контроллер, контракт репозитория)
├── Product/         # Пакет товаров (модель, репозиторий, сервис, DTO, HTTP)
├── Customer/        # Пакет клиентов (модель, репозиторий, ресурс)
├── Order/           # Пакет заказов (модель, enum, репозиторий, сервис, DTO, HTTP, события)
└── Export/          # Пакет экспорта (модель, enum, репозиторий, джоба, слушатель)
```
## Требования

- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/install/)

## Запуск проекта

### 1. Клонировать репозиторий

```bash
git clone <repository-url>
```

### 2. Поднять контейнеры

```bash
cd _dev
docker-compose up -d
```

> При первом запуске контейнер автоматически:
> - создаёт `.env` из `.env.example` (если `.env` отсутствует)
> - генерирует `APP_KEY` (`php artisan key:generate`)
> - создаёт символическую ссылку storage (`php artisan storage:link`)
> - запускает миграции и сидеры (`php artisan migrate --force --seed`)
>
> Для кастомных настроек скопируйте `.env.example` вручную и отредактируйте **до** запуска контейнеров.

Это поднимет контейнеры:
- `ekapak_app` — PHP-FPM 8.4 + Supervisor (PHP-FPM + queue worker)
- `ekapak_nginx` — Nginx (порт **8080**)
- `ekapak_mariadb` — MariaDB 11 (порт **3306**)
- `ekapak_redis` — Redis 7 (порт **6379**)
- `ekapak_composer` — установка зависимостей

Миграции и сидеры запускаются автоматически при старте контейнера. Тестовые данные:
- ~20 товаров автозапчастей в 5 категориях (Двигатель, Тормоза, Подвеска, Электрика, Фильтры)
- 5 клиентов
- 10 заказов с позициями

### 3. Проверить работу

```bash
curl http://localhost:8080/api/v1/products
```

## Очередь

Воркер очередей запускается автоматически через Supervisor внутри контейнера `ekapak_app`. Ручной запуск не требуется.

При необходимости можно запустить воркер вручную:

```bash
docker exec ekapak_app php artisan queue:work redis --tries=3
```

## Запуск тестов

```bash
docker exec ekapak_app php artisan test
```

## API Endpoints

Базовый URL: `http://localhost:8080/api/v1`

### Товары

| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/products` | Список товаров с фильтрацией и пагинацией |

**Параметры запроса (GET /products):**
- `category` — фильтр по категории
- `search` — поиск по названию и SKU (ILIKE)
- `per_page` — количество на страницу (1-100)

### Заказы

| Метод | URL | Описание |
|-------|-----|----------|
| POST | `/orders` | Создание заказа |
| GET | `/orders` | Список заказов с фильтрацией |
| GET | `/orders/{id}` | Детали заказа |
| PATCH | `/orders/{id}/status` | Обновление статуса заказа |

**POST /orders** — создание заказа:
```json
{
  "customer_id": 1,
  "items": [
    { "product_id": 1, "quantity": 2 },
    { "product_id": 3, "quantity": 1 }
  ]
}
```

**GET /orders** — параметры фильтрации:
- `status` — фильтр по статусу (new, confirmed, processing, shipped, completed, cancelled)
- `customer_id` — фильтр по клиенту
- `date_from`, `date_to` — фильтр по дате
- `per_page` — количество на страницу

**PATCH /orders/{id}/status** — обновление статуса:
```json
{
  "status": "confirmed"
}
```

### Статусы заказа

Допустимые переходы:
- `new` → `confirmed`, `cancelled`
- `confirmed` → `processing`, `cancelled`
- `processing` → `shipped`
- `shipped` → `completed`

При переходе в `confirmed` автоматически создаётся задача экспорта заказа во внешнюю систему.

### Авторизация

В проекте **не реализована авторизация и аутентификация пользователей**. Все API-эндпоинты доступны без токена. Проект демонстрирует архитектуру и бизнес-логику, но не предназначен для использования в продакшене без добавления механизма авторизации (например, Laravel Sanctum или Passport).

### Rate Limiting

`POST /orders` — 10 запросов в минуту по IP.

## Swagger-документация

Генерация документации:

```bash
docker exec ekapak_app php artisan l5-swagger:generate
```

Документация доступна по адресу: `http://localhost:8080/api/documentation`