# 1. Use the PHP 8.4 version of the image
FROM richarvey/nginx-php-fpm:php83-latest

# 2. Set the working directory
WORKDIR /var/www/html

# 3. Copy all project files
COPY . .

# 4. Install dependencies 
# REMOVED --ignore-platform-reqs so Composer can verify everything is correct
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 5. Set Permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Increase PHP memory limit
RUN echo "memory_limit=512M" > /usr/local/etc/php/conf.d/memory-limit.ini

# 6. Set Environment Variables for Render
ENV WEBROOT /var/www/html/public
ENV APP_ENV production
ENV APP_DEBUG false
ENV RUN_SCRIPTS 1
ENV PORT 80

# 7. Make the deployment script executable
RUN chmod +x /var/www/html/scripts/00-laravel-deploy.sh

# 8. Tell the container which script to run on startup
ENTRYPOINT ["/var/www/html/scripts/00-laravel-deploy.sh"]