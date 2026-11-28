#!/bin/sh
set -e

# Ensure required Laravel writable directories exist
mkdir -p /app/storage/framework/sessions \
         /app/storage/framework/views \
         /app/storage/framework/cache/data \
         /app/storage/logs \
         /app/bootstrap/cache \
         /tmp/nginx_client_body \
         /tmp/nginx_proxy \
         /tmp/nginx_fastcgi \
         /tmp/nginx_uwsgi \
         /tmp/nginx_scgi

# Auto-cache Laravel config/routes/views in production to cut per-request RAM & CPU
if [ "${APP_ENV:-local}" = "production" ] || [ "${LARAVEL_AUTO_OPTIMIZE:-false}" = "true" ]; then
    if [ -f /app/artisan ]; then
        php /app/artisan optimize --no-interaction >/dev/null 2>&1 || true
    fi
fi

# Graceful shutdown handler for both PHP-FPM and Nginx
shutdown() {
    if [ -f /tmp/php-fpm.pid ]; then
        kill -QUIT "$(cat /tmp/php-fpm.pid)" 2>/dev/null || true
    fi
    if [ -f /tmp/nginx.pid ]; then
        kill -QUIT "$(cat /tmp/nginx.pid)" 2>/dev/null || true
    fi
    exit 0
}
trap shutdown TERM INT QUIT

# Start PHP-FPM in background (pm = ondemand -> 0 workers until first PHP request)
php-fpm -y /usr/local/etc/php-fpm.d/www.conf

# Run Nginx in foreground as PID 1 child
exec nginx -g "daemon off;"
