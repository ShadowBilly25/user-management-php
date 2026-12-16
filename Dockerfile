FROM php:8.4-cli

RUN apt-get update && apt-get install -y git unzip libsqlite3-dev libzip-dev \
    && docker-php-ext-install pdo_sqlite zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && touch database/database.sqlite

CMD sh -c "php artisan migrate:fresh --force --seed && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"