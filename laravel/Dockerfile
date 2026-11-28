FROM php:8.4-cli

RUN apt-get update && apt-get install -y git unzip zip libsqlite3-dev libonig-dev libcurl4-openssl-dev && docker-php-ext-install pdo_sqlite sqlite3 mbstring curl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . /var/www/html

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database && touch database/database.sqlite && chmod -R 775 storage bootstrap/cache database

RUN composer install --no-dev --optimize-autoloader --no-interaction

EXPOSE 10000

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
