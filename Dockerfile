
FROM dunglas/frankenphp:1-php8.3-bookworm AS base

RUN install-php-extensions \
    pdo_pgsql \
    pgsql \
    intl \
    zip \
    opcache \
    pcntl

WORKDIR /app

# Install Composer dependencies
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

RUN composer dump-autoload --no-dev --optimize

# Build frontend assets
FROM node:22-alpine AS assets

WORKDIR /app

COPY package*.json ./

RUN if [ -f package-lock.json ]; then npm ci; \
    elif [ -f package.json ]; then npm install; \
    fi

COPY . .

RUN if [ -f package.json ]; then npm run build; fi

# Production runtime
FROM base AS runtime

COPY --from=dependencies /app /app

COPY --from=assets /app/public /app/public

COPY Caddyfile /etc/frankenphp/Caddyfile

RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    bootstrap/cache \
    && chown -R www-data:www-data /app/storage /app/bootstrap/cache \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    PORT=80

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
