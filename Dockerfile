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
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && mkdir /data && chown www-data:www-data /data
WORKDIR /app
COPY --from=build --chown=www-data:www-data /app .
ENV LOG_CHANNEL=stderr DB_DATABASE=/data/blog.sqlite
USER www-data
EXPOSE 8000
# The built-in server stops on SIGINT and ignores the SIGTERM that docker stop sends.
STOPSIGNAL SIGINT
CMD ["./start.sh"]
