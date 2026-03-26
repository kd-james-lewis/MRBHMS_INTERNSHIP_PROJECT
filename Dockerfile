# 1. Back to 'latest' (This currently uses PHP 8.3)
FROM richarvey/nginx-php-fpm:latest

# 2. Set the working directory
WORKDIR /var/www/html

# 3. Copy project files
COPY . .

# 4. Install dependencies while ignoring PHP version restrictions
# This is the "logic" that bypasses the PHP 8.4 requirement error
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

# 5. Set Environment variables
ENV WEBROOT /var/www/html/public
ENV APP_ENV production
ENV APP_DEBUG false

# 6. Fix permissions and setup scripts
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod +x /var/www/html/scripts/00-laravel-deploy.sh

# ... (rest of your Dockerfile above)

# Make the script executable
RUN chmod +x /var/www/html/scripts/00-laravel-deploy.sh

# This specific image (richarvey) looks for this variable to run startup tasks
ENV RUN_SCRIPTS=1