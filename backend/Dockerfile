FROM php:8.3-fpm-alpine

# System deps
RUN apk add --no-cache git curl zip unzip libpng-dev libjpeg-turbo-dev libwebp-dev oniguruma-dev icu-dev bash

# PHP extensions
RUN docker-php-ext-configure gd --with-jpeg --with-webp \
 && docker-php-ext-install pdo_mysql mbstring gd intl

# Install Composer (copy from official image)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install Composer, dependencies, etc.

CMD php artisan serve --host=0.0.0.0 --port=8000

# Optional: speed up composer inside container
ENV COMPOSER_ALLOW_SUPERUSER=1

# (We mount the code as a volume, so composer install will be run later)
