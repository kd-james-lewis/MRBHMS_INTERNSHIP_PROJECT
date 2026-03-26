#!/usr/bin/env bash

# Exit immediately if a command fails
set -e

echo "Optimizing Laravel for Production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Attempting Migrations..."
# Corrected: Removed the invalid --ignore-platform-reqs flag
php artisan migrate --force || echo "Migrations failed, but starting app anyway..."