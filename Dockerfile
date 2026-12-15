FROM php:8.3-apache

# pdo_pgsql conecta la app con Postgres (Neon); Composer necesita unzip
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Apache publica solo la carpeta public y escucha en el puerto que asigna Render
ENV PORT=10000
RUN sed -i 's#/var/www/html#/var/www/html/public#; s#\*:80#*:${PORT}#' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's#^Listen 80#Listen ${PORT}#' /etc/apache2/ports.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

# Al arrancar: actualiza las tablas, guarda la configuración en caché e inicia Apache
CMD ["sh", "-c", "php artisan migrate --force && php artisan optimize && exec apache2-foreground"]