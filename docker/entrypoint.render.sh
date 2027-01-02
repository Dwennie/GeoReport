#!/bin/sh
set -e

PORT="${PORT:-10000}"

echo "==> Configuring Apache to listen on port ${PORT}..."
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

rm -f /var/www/html/public/hot

echo "==> Linking public storage..."
php artisan storage:link --force || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "==> Running database migrations..."
    php artisan migrate --force
fi

if [ "${SEED_IF_EMPTY:-true}" = "true" ]; then
    USER_COUNT=$(php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        try {
            echo App\Models\User::count();
        } catch (Throwable $e) {
            echo "0";
        }
    ' 2>/dev/null || echo "0")

    if [ "$USER_COUNT" = "0" ]; then
        echo "==> Empty database detected. Seeding initial Loon barangays, categories, and admin..."
        php artisan db:seed --force
    else
        echo "==> Database already seeded (${USER_COUNT} users). Skipping seed."
    fi
fi

if [ "${APP_ENV:-production}" = "production" ]; then
    echo "==> Caching Laravel config, routes, and views..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "==> Starting Apache..."
exec "$@"
