#!/bin/sh
set -e

cd /var/www/html

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

if [ ! -f .env ]; then
    cp .env.example .env
fi

composer install --no-interaction --prefer-dist --optimize-autoloader

if [ -z "${APP_KEY}" ] && ! grep -Eq '^APP_KEY=.+' .env; then
    php artisan key:generate --ansi --force
fi

echo "Waiting for PostgreSQL..."
attempt=0
until php -r '
$host = getenv("DB_HOST") ?: "postgres";
$port = getenv("DB_PORT") ?: "5432";
$db = getenv("DB_DATABASE") ?: "employee_management";
$user = getenv("DB_USERNAME") ?: "laravel";
$pass = getenv("DB_PASSWORD") ?: "secret";
try {
    new PDO("pgsql:host={$host};port={$port};dbname={$db}", $user, $pass);
    exit(0);
} catch (Throwable $e) {
    exit(1);
}
'; do
    attempt=$((attempt + 1))
    if [ "$attempt" -gt 30 ]; then
        echo "PostgreSQL is not available."
        exit 1
    fi
    sleep 2
done

php artisan migrate --force --seed
php artisan storage:link || true

chmod -R ugo+rwx storage bootstrap/cache

exec docker-php-entrypoint php-fpm
