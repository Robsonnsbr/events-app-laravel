#!/bin/sh
set -e

cd /var/www/html

if [ ! -d "vendor" ]; then
    echo "vendor/ not found, running composer install..."
    composer install --no-interaction --prefer-dist
fi

php artisan migrate --force --no-interaction

exec php artisan serve --host=0.0.0.0 --port=8000
