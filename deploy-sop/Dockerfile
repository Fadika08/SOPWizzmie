FROM composer:2 AS composer-bin

FROM php:8.4-fpm-bookworm AS app

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libonig-dev libzip-dev poppler-utils \
    && docker-php-ext-install -j"$(nproc)" bcmath pdo_mysql zip \
    && if ! php -r 'exit(extension_loaded("mbstring") ? 0 : 1);'; then docker-php-ext-install mbstring; fi \
    && if ! php -r 'exit(extension_loaded("Zend OPcache") ? 0 : 1);'; then docker-php-ext-install opcache; fi \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY --from=composer-bin /usr/bin/composer /usr/local/bin/composer
COPY . .
RUN mkdir -p bootstrap/cache storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && composer check-platform-reqs --no-dev \
    && chown -R www-data:www-data storage bootstrap/cache

COPY deploy-sop/php.ini /usr/local/etc/php/conf.d/zz-sop.ini
COPY deploy-sop/php-fpm.conf /usr/local/etc/php-fpm.d/zzz-sop.conf

FROM node:22-bookworm-slim AS assets

WORKDIR /var/www/html
COPY package.json package-lock.json ./
RUN npm ci --include=dev
COPY . .
COPY --from=app /var/www/html/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN npm run build

FROM app AS runtime
COPY --from=assets /var/www/html/public/build ./public/build

FROM nginx:stable AS web
COPY --from=runtime /var/www/html/public /var/www/html/public
COPY deploy-sop/nginx-container.conf /etc/nginx/conf.d/default.conf
