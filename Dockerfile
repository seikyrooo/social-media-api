FROM php:8.4-cli-alpine AS base
WORKDIR /app
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./

FROM base AS test
RUN composer install --no-scripts --no-interaction
COPY . .
RUN composer dump-autoload && vendor/bin/pint --test && vendor/bin/phpunit

FROM base AS build
RUN composer install --no-dev --no-scripts --no-interaction
COPY . .
RUN composer dump-autoload --no-dev && rm -r tests phpunit.xml

FROM php:8.4-cli-alpine
RUN apk add --no-cache libpq \
    && apk add --no-cache --virtual .build-deps libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && apk del .build-deps \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
WORKDIR /app
COPY --from=build --chown=www-data:www-data /app .
ENV LOG_CHANNEL=stderr
USER www-data
EXPOSE 8000
# The built-in server stops on SIGINT and ignores the SIGTERM that docker stop sends.
STOPSIGNAL SIGINT
CMD ["./start.sh"]
