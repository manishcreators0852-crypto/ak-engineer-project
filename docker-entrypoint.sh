
#!/bin/sh

set -e

echo "=================================="
echo "Starting Laravel Application"
echo "=================================="

cd /app

echo "Clearing configuration..."
php artisan config:clear

echo "Running database migrations..."
php artisan migrate --force

echo "Caching configuration..."
php artisan config:cache

echo "Caching views..."
php artisan view:cache

echo "Starting FrankenPHP..."

exec "$@"
