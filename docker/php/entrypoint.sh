#!/bin/sh

echo "Container started..."

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan key:generate --force

echo "Waiting for DB..."
sleep 10

php artisan migrate --force

exec "$@"
