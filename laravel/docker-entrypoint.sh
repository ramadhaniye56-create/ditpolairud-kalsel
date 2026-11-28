#!/bin/sh
set -e

cd /var/www/html
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database
touch database/database.sqlite

if [ ! -f .env ]; then
  cp .env.example .env
fi

sed -i 's|DB_CONNECTION=.*|DB_CONNECTION=sqlite|' .env
sed -i 's|DB_DATABASE=.*|DB_DATABASE=/var/www/html/database/database.sqlite|' .env
sed -i 's|APP_DEBUG=.*|APP_DEBUG=false|' .env
sed -i 's|APP_ENV=.*|APP_ENV=production|' .env

php artisan key:generate --force
php artisan migrate --seed --force
php artisan view:cache
php artisan route:cache

PORT_VALUE=${PORT:-10000}
exec php -S 0.0.0.0:${PORT_VALUE} -t public
