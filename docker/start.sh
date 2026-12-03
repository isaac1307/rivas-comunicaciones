#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

# Ajustar Apache al puerto dinámico que asigna Render
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Preparar SQLite si se usa DB_CONNECTION=sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p /var/www/html/database
    touch /var/www/html/database/database.sqlite
    chown -R www-data:www-data /var/www/html/database
fi

# Asegurar permisos de escritura
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Ejecutar migraciones si está habilitado (o si es SQLite en demo)
if [ "${RUN_MIGRATIONS:-false}" = "true" ] || [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    php artisan migrate --force || true
fi

# Optimizar cachés de Laravel en producción
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground
