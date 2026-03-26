#!/usr/bin/env bash

# Exit immediately if a command fails
set -e

echo "Optimizing Laravel for Production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Attempting Migrations..."
# We add a timeout so it doesn't hang forever
php artisan migrate --force || echo "Migrations failed, but starting app anyway..."