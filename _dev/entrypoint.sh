#!/bin/sh
set -e

HOST_UID=$(stat -c '%u' /var/www)
HOST_GID=$(stat -c '%g' /var/www)

if [ "$HOST_UID" != "0" ]; then
    usermod -u "$HOST_UID" www-data 2>/dev/null || true
    groupmod -g "$HOST_GID" www-data 2>/dev/null || true
fi

chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
chmod -R 775 /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
