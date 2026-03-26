# 1. Use the PHP 8.4 version of the image
FROM richarvey/nginx-php-fpm:php84

# 2. Set the working directory
WORKDIR /var/www/html

# 3. Copy project files
COPY . .

# 4. Install dependencies (Added the 'ignore' flag just to be safe)
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

# 5. Set Environment variables for Render
ENV WEBROOT /var/www/html/public
ENV APP_ENV production
ENV APP_DEBUG false

# 6. Fix permissions for Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod +x /var/www/html/scripts/00-laravel-deploy.sh