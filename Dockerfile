FROM richarvey/nginx-php-fpm:latest

COPY . /var/www/html
ENV WEBROOT /var/www/html/public
ENV APP_ENV production

# 1. Install Node.js and NPM inside the server container
RUN apk add --no-cache nodejs npm

# 2. Build your CSS and JavaScript visual assets
RUN npm install
RUN npm run build

# 3. Clean install PHP dependencies
RUN composer install --no-dev --no-interaction --prefer-dist
