# syntax=docker/dockerfile:1.7
FROM jed.ocir.io/axsmatigqj6i/php-8.2-fpm-alpine:latest

USER root
WORKDIR /var/www/html

ENV NODE_VERSION=16.20.2
RUN --mount=type=cache,target=/var/cache/apk \
    apk add \
        openjdk11 \
        jq \
        nginx \
        supervisor \
        bash \
        curl \
        nano \
        git \
        build-base \
        python3 \
    && curl -fsSL https://unofficial-builds.nodejs.org/download/release/v${NODE_VERSION}/node-v${NODE_VERSION}-linux-x64-musl.tar.xz \
       | tar -xJ -C /usr/local --strip-components=1 \
    && git config --system --add safe.directory /var/www/html

ENV COMPOSER_ALLOW_SUPERUSER=1
COPY composer.json composer.lock ./
RUN --mount=type=cache,target=/tmp/composer-cache \
    COMPOSER_CACHE_DIR=/tmp/composer-cache \
    composer install \
      --no-interaction \
      --no-dev \
      --prefer-dist \
      --no-progress \
      --optimize-autoloader \
      --no-scripts


COPY --chown=www-data:www-data package.json package-lock.json ./
RUN --mount=type=cache,target=/home/www-data/.npm,uid=82,gid=82 \
    su -s /bin/bash -c "npm install --legacy-peer-deps --no-audit --no-fund" www-data

COPY --chown=www-data:www-data . .

RUN composer run-script post-autoload-dump || php artisan package:discover --ansi

ARG NPM_SCRIPT=dev
RUN --mount=type=cache,target=/home/www-data/.npm,uid=82,gid=82 \
    su -s /bin/bash -c "npm run ${NPM_SCRIPT}" www-data

RUN mkdir -p /var/log/php-fpm /var/log/nginx \
    && chown -R www-data:www-data \
      /var/www/html/storage \
      /var/www/html/bootstrap/cache \
      /var/log/php-fpm \
      /var/log/nginx

COPY nginx/erp.conf                 /etc/nginx/conf.d/default.conf
COPY nginx/nginx.conf               /etc/nginx/nginx.conf
COPY supervisor/supervisord.conf    /etc/supervisor/conf.d/supervisord.conf

EXPOSE 80 9000
CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]