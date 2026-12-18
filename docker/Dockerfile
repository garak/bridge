FROM composer:2.11 AS composer
FROM ghcr.io/php/pie:bin AS pie
FROM php:8.6-cli-alpine

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY --from=pie /pie /usr/local/bin/pie

# pcov 1.0.12 does not compile on PHP 8.6 (INI_STR/INI_BOOL removed).
# Switch back to a tagged release once one supports 8.6.
RUN apk add --no-cache oniguruma \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS oniguruma-dev \
    && docker-php-ext-install mbstring \
    && pie install pecl/pcov:dev-issue-php86a2 \
    && apk del .build-deps

WORKDIR /srv/bridge
