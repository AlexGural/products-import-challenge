FROM php:8.5-cli-alpine

RUN apk add --no-cache \
        git \
        unzip \
        sqlite-dev \
        libzip-dev \
        linux-headers \
        $PHPIZE_DEPS \
    && docker-php-ext-install pdo pdo_sqlite zip \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && rm -rf /tmp/pear /var/cache/apk/*

COPY docker/php/conf.d/xdebug.ini $PHP_INI_DIR/conf.d/99-xdebug.ini
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

WORKDIR /app
