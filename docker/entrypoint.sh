#!/usr/bin/env bash
set -e

cd /var/www/html

PORT="${PORT:-8080}"
sed -i "s/Listen 8080/Listen ${PORT}/" /etc/apache2/ports.conf || true
sed -i "s/:8080/:${PORT}/" /etc/apache2/sites-available/000-default.conf || true

php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

exec apache2-foreground
