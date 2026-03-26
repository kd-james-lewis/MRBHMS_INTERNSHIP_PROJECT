FROM richarvey/nginx-php-fpm:latest

# 1. Set the working directory correctly
WORKDIR /var/www/html

# 2. Copy your project files
COPY . .

# 3. Fix permissions and install dependencies
# We run composer as root to ensure the vendor folder is created
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 4. Set the Webroot for Nginx
ENV WEBROOT /var/www/html/public
ENV APP_ENV production
ENV APP_DEBUG false

# 5. Ensure the scripts folder is executable
RUN chmod +x /var/www/html/scripts/00-laravel-deploy.sh

# The image automatically starts Nginx and PHP-FPM