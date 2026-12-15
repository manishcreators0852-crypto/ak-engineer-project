
#!/bin/sh

set -e

echo "Starting Laravel..."

php artisan config:clear

echo "Running database migrations..."

php artisan migrate --force

echo "Caching Laravel configuration..."

php artisan config:cache
php artisan view:cache

echo "Starting FrankenPHP..."

exec "$@"
