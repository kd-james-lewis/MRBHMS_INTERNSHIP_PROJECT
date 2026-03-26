#!/usr/bin/env bash

# Run composer here instead of in the Dockerfile build
echo "Installing dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "Running migrations..."
php artisan migrate --force

echo "Caching logic..."
php artisan config:cache
php artisan route:cache