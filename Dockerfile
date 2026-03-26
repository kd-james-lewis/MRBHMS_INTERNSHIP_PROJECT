FROM richarvey/nginx-php-fpm:latest

# 1. Set the working directory
WORKDIR /var/www/html

# 2. Copy all project files from your repo to the container
COPY . .

# 3. Install dependencies
# Using --ignore-platform-reqs to bypass the PHP 8.4 requirement for Laravel 12
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

# 4. Set Permissions
# This ensures the web server can write to the storage and cache folders
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Increase PHP memory limit directly in the config
RUN echo "memory_limit=512M" > /usr/local/etc/php/conf.d/memory-limit.ini

# 5. Set Environment Variables for Render
ENV WEBROOT /var/www/html/public
ENV APP_ENV production
ENV APP_DEBUG false
ENV RUN_SCRIPTS 1
ENV PORT 80

# 6. Make the deployment script executable
RUN chmod +x /var/www/html/scripts/00-laravel-deploy.sh