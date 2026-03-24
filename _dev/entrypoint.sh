#!/bin/sh
set -e

HOST_UID=$(stat -c '%u' /var/www)
HOST_GID=$(stat -c '%g' /var/www)

if [ "$HOST_UID" != "0" ]; then
    usermod -u "$HOST_UID" www-data 2>/dev/null || true
    groupmod -g "$HOST_GID" www-data 2>/dev/null || true
fi

if [ ! -f /var/www/.env ] && [ -f /var/www/.env.example ]; then
    cp /var/www/.env.example /var/www/.env
    php artisan key:generate
    php artisan storage:link 2>/dev/null || true
fi

# Загрузка переменных из .env для проверки подключения к БД
if [ -f /var/www/.env ]; then
    export $(grep -v '^#' /var/www/.env | grep -E '^DB_' | xargs)
fi

chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
chmod -R 775 /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true

echo "Ожидание готовности базы данных..."
until php -r "new PDO('mysql:host=${DB_HOST};port=${DB_PORT}', '${DB_USERNAME}', '${DB_PASSWORD}');" 2>/dev/null; do
    sleep 2
done
echo "База данных готова."

php artisan migrate --force --seed

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
