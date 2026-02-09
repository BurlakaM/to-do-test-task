# ---------- NODE BUILD ----------
FROM node:20 as nodebuilder

WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build


# ---------- PHP ----------
FROM php:8.3-fpm

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libxml2-dev

RUN docker-php-ext-install pdo_mysql gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . .
COPY --from=nodebuilder /app/public/build /var/www/public/build

RUN composer install --no-dev --optimize-autoloader

COPY docker/php/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

RUN chown -R www-data:www-data /var/www

ENTRYPOINT ["/entrypoint.sh"]
CMD ["php-fpm"]
