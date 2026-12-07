FROM php:8.4-cli
RUN apt-get update && apt-get install -y libpq-dev unzip git libzip-dev && rm -rf /var/lib/apt/lists/* \
 && docker-php-ext-install pdo_pgsql pcntl zip && pecl install redis && docker-php-ext-enable redis
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
