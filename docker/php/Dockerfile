# Imagen base de PHP-FPM para servir la aplicación Laravel.
FROM php:8.4-fpm

# Dependencias del sistema y extensiones de PHP necesarias para PostgreSQL.
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Composer (copiado desde la imagen oficial).
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Script de arranque: instala dependencias, prepara el .env, genera la APP_KEY
# y ejecuta las migraciones antes de levantar PHP-FPM.
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]
