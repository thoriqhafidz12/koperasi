# =============================================================================
# Lightweight Production Image: PHP 8.3 FPM (Alpine) + Nginx
# Target: ~25-45 MB idle RSS per container (vs ~150-300 MB with artisan serve)
# Compatible as drop-in replacement for all 4 Laravel projects on 4 GB VPS
# =============================================================================
FROM php:8.3-fpm-alpine

# Default tunable runtime env vars
ENV PHP_MEMORY_LIMIT=128M \
    OPCACHE_MEMORY=64 \
    OPCACHE_VALIDATE_TIMESTAMPS=0

# Install minimal runtime libraries + Nginx, compile PHP extensions, then purge build deps
RUN apk add --no-cache \
        nginx \
        libpng \
        libjpeg-turbo \
        freetype \
        libzip \
        libxml2 \
        oniguruma \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libzip-dev \
        libxml2-dev \
        oniguruma-dev \
        linux-headers \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        opcache \
    && apk del .build-deps \
    && rm -rf /var/cache/apk/* /tmp/*

# Include Composer binary (~3 MB) for maintenance/deploy commands
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy compressed PHP, PHP-FPM, Nginx configs, and lightweight entrypoint
COPY php/php.ini /usr/local/etc/php/conf.d/99-vps-compressed.ini
COPY php/www.conf /usr/local/etc/php-fpm.d/www.conf
COPY nginx/nginx.conf /etc/nginx/nginx.conf
COPY nginx/default.conf /etc/nginx/http.d/default.conf
COPY entrypoint.sh /usr/local/bin/entrypoint.sh

# Create non-root www user (UID/GID 1000) and prepare writable dirs
RUN addgroup -g 1000 -S www \
    && adduser -u 1000 -S -G www -s /bin/sh www \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && rm -f /usr/local/etc/php-fpm.d/zz-docker.conf /usr/local/etc/php-fpm.d/docker.conf \
    && mkdir -p /app /var/lib/nginx /var/log/nginx \
    && chown -R www:www /app /var/lib/nginx /var/log/nginx

WORKDIR /app
USER www

EXPOSE 8000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
