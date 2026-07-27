FROM php:8.4-fpm-alpine

RUN apk add --no-cache \
        icu-dev \
        icu-data-full \
        postgresql-dev \
    && docker-php-ext-install -j"$(nproc)" intl opcache pdo_pgsql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Слой зависимостей кешируется, пока composer.lock не изменился.
COPY composer.json composer.lock symfony.lock ./
RUN composer install --prefer-dist --no-interaction --no-scripts

COPY . .
RUN composer dump-autoload --optimize \
    && php bin/console cache:clear

CMD ["php-fpm"]
