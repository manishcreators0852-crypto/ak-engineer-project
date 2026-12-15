
# ==========================================
# BASE IMAGE
# ==========================================
FROM dunglas/frankenphp:1-php8.3-bookworm AS base

RUN install-php-extensions \
    pdo_pgsql \
    pgsql \
    intl \
    zip \
    opcache \
    pcntl

WORKDIR /app


# ==========================================
# COMPOSER DEPENDENCIES
# ==========================================
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

COPY . .

RUN mkdir -p \
    bootstrap/cache \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

RUN composer dump-autoload \
    --no-dev \
    --optimize \
    --no-scripts

RUN php artisan package:discover --ansi


# ==========================================
# FRONTEND BUILD
# ==========================================
FROM node:22-alpine AS assets

WORKDIR /app

COPY package*.json ./

RUN if [ -f package-lock.json ]; then \
        npm ci; \
    else \
        npm install; \
    fi

COPY . .

# Build CSS and JS
RUN npm run build

# Verify Vite build
RUN test -f public/build/manifest.json


# ==========================================
# PRODUCTION RUNTIME
# ==========================================
FROM base AS runtime

WORKDIR /app

COPY --from=dependencies /app /app

# Copy compiled frontend assets
COPY --from=assets /app/public/build /app/public/build

COPY Caddyfile /etc/frankenphp/Caddyfile


# ==========================================
# STARTUP SCRIPT
# ==========================================
RUN printf '%s\n' \
    '#!/bin/sh' \
    'set -e' \
    'cd /app' \
    'echo "Starting Laravel..."' \
    'php artisan config:clear' \
    'echo "Running database migrations..."' \
    'php artisan migrate --force' \
    'echo "Caching Laravel..."' \
    'php artisan config:cache' \
    'php artisan view:cache' \
    'echo "Starting FrankenPHP..."' \
    'exec "$@"' \
    > /usr/local/bin/docker-entrypoint \
    && chmod 755 /usr/local/bin/docker-entrypoint


# ==========================================
# PERMISSIONS
# ==========================================
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && mkdir -p \
        storage/logs \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        bootstrap/cache \
        /config/caddy \
        /data/caddy \
    && chown -R www-data:www-data \
        /app/storage \
        /app/bootstrap/cache \
        /config/caddy \
        /data/caddy

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

EXPOSE 80

USER www-data

ENTRYPOINT ["sh", "/usr/local/bin/docker-entrypoint"]

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
