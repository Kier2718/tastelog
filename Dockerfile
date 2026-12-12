# TasteLog en producción (Render): PHP 8.3 + Apache + pdo_pgsql.
FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Render indica el puerto en la variable PORT (10000 por defecto); Apache debe escuchar ahí.
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

# Sin mostrar errores de PHP al público (van al log de Render).
RUN { echo 'display_errors=Off'; echo 'log_errors=On'; echo 'error_log=/proc/self/fd/2'; } > /usr/local/etc/php/conf.d/produccion.ini

COPY . /var/www/html/
EXPOSE 10000
