#!/bin/sh
set -e

PORT="${PORT:-8080}"
sed "s/__PORT__/${PORT}/g" /etc/nginx/http.d/default.conf.template > /etc/nginx/http.d/default.conf

: "${APP_KEY:?APP_KEY must be set before starting the production container}"
case "$APP_KEY" in
    base64:*)
        ;;
    *)
        if [ "$(printf '%s' "$APP_KEY" | wc -c)" -ne 32 ]; then
            echo "ERROR: APP_KEY must be a base64:... key (run: php artisan key:generate --show) or an exact 32-byte string." >&2
            exit 1
        fi
        ;;
esac
: "${DB_HOST:?DB_HOST must point to the production database}"
: "${DB_DATABASE:?DB_DATABASE must be set before running migrations}"
: "${DB_USERNAME:?DB_USERNAME must be set before running migrations}"

# Ensure required runtime directories exist (e.g. when a fresh volume is mounted)
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /run/nginx

# Link storage if missing
if [ ! -L /var/www/html/public/storage ]; then
    php artisan storage:link --force
fi

# Cache config/routes/views in production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Ensure php-fpm (www-data) owns runtime and cached files
chown -R www-data:www-data storage bootstrap/cache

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
