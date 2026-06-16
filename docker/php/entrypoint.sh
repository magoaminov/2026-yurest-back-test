#!/bin/sh
set -e

cd /var/www

# Instala las dependencias de Composer si todavía no existen.
if [ ! -f vendor/autoload.php ]; then
    echo "==> Instalando dependencias de Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Crea el .env a partir del ejemplo si no existe.
if [ ! -f .env ]; then
    echo "==> Creando .env a partir de .env.example..."
    cp .env.example .env
fi

# Genera la clave de la aplicación si aún no está definida.
if ! grep -q '^APP_KEY=base64:' .env; then
    echo "==> Generando APP_KEY..."
    php artisan key:generate --force
fi

# Ejecuta las migraciones (idempotente; seguro en cada arranque).
echo "==> Ejecutando migraciones..."
php artisan migrate --force

exec "$@"
