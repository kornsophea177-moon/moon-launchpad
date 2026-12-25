#!/bin/sh
set -e

PORT="${PORT:-8080}"
sed -i "s/__PORT__/${PORT}/g" /etc/nginx/http.d/default.conf

: "${APP_KEY:?APP_KEY must be set before starting the production container}"
: "${DB_HOST:?DB_HOST must point to the production database}"
: "${DB_DATABASE:?DB_DATABASE must be set before running migrations}"
: "${DB_USERNAME:?DB_USERNAME must be set before running migrations}"

# Link storage if missing
if [ ! -L /var/www/html/public/storage ]; then
    php artisan storage:link --force
fi

# Cache config/routes/views in production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Fail the deployment if the database is unreachable or migrations fail.
echo "Running database migrations..."
php artisan migrate --force

# Keep the supported networks available on a fresh production database without
# creating the demo accounts and token data in DatabaseSeeder.
php artisan db:seed --class=ChainSeeder --force

if [ "$RUN_SEED" = "true" ]; then
    echo "Running database seeders..."
    php artisan db:seed --force
fi

php-fpm -D
exec nginx -g "daemon off;"
