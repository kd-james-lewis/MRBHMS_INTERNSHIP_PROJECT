FROM richarvey/nginx-php-fpm:latest

COPY . .

# Image Configuration
ENV WEBROOT /var/www/html/public
ENV RUN_SCRIPTS 1
ENV SKIP_COMPOSER 1 
# ^ This tells the image NOT to run composer during the build to avoid the error.

# Laravel Configuration
ENV APP_ENV production
ENV APP_DEBUG false
ENV COMPOSER_ALLOW_SUPERUSER 1

# Give permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

CMD ["/start.sh"]