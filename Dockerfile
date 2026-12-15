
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
    elif [ -f package.json ]; then \
        npm install; \
    fi

COPY . .

RUN if [ -f package.json ]; then npm run build; fi


# ==========================================
# PRODUCTION RUNTIME
# ==========================================
FROM base AS runtime

WORKDIR /app

COPY --from=dependencies /app /app

COPY --from=assets /app/public /app/public

COPY Caddyfile /etc/frankenphp/Caddyfile

# Copy startup script
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint

# Fix Windows line endings and permissions
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint \
    && chmod 755 /usr/local/bin/docker-entrypoint \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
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

ENTRYPOINT ["/usr/local/bin/docker-entrypoint"]

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
