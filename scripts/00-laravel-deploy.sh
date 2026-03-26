#!/usr/bin/env bash

# Exit immediately if a command fails
set -e

echo "Optimizing Laravel for Production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Attempting Migrations..."
# Added --ignore-platform-reqs to bypass the PHP 8.4 requirement during boot
php artisan migrate --force --ignore-platform-reqs || echo "Migrations failed, but starting app anyway..."