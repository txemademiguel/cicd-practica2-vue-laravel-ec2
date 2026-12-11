FROM php:8.3-fpm-alpine

# Instalación de dependencias del sistema y extensiones de PHP para MySQL
RUN apk add --no-cache bash mysql-client zip libzip-dev
RUN docker-php-ext-install pdo pdo_mysql zip

# Copiar Composer desde la imagen oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Instalación de dependencias de PHP
RUN composer install --no-dev --optimize-autoloader || true
RUN mkdir -p storage bootstrap/cache && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
