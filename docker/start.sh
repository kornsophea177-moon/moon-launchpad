#!/bin/sh
set -e

PORT="${PORT:-8080}"
sed -i "s/__PORT__/${PORT}/g" /etc/nginx/http.d/default.conf

# Link storage if missing
if [ ! -L /var/www/html/public/storage ]; then
    php artisan storage:link --force || true
fi

# Cache config/routes/views in production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations safely when DB is configured
if [ -n "$DB_HOST" ] && [ -n "$DB_DATABASE" ]; then
    echo "Running database migrations..."
    php artisan migrate --force || echo "Warning: migration failed; check DB env vars."
fi

if [ "$RUN_SEED" = "true" ]; then
    echo "Running database seeders..."
    php artisan db:seed --force || true
fi

php-fpm -D
exec nginx -g "daemon off;"
