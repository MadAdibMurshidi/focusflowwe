FROM richarvey/nginx-php-fpm:latest
COPY . /var/www/html
ENV WEBROOT /var/www/html/public
ENV APP_ENV production
RUN composer install --no-dev --no-interaction --prefer-dist