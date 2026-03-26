#!/usr/bin/env bash

# Clear caches to ensure the new .env values are read
php artisan config:clear
php artisan route:clear

# Run migrations automatically
# The --force is mandatory in production
php artisan migrate --force