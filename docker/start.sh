#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Render generates the bare base64 value; Laravel needs the "base64:" prefix.
case "$APP_KEY" in
    "") echo "APP_KEY is not set" >&2; exit 1 ;;
    base64:*) ;;
    *) APP_KEY="base64:$APP_KEY" ;;
esac
export APP_KEY
export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost:$PORT}}"
export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"

sed -ri "s/^Listen .*/Listen $PORT/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:$PORT>/" /etc/apache2/sites-available/000-default.conf

touch "$DB_DATABASE"
php artisan migrate --force
[ -f database/data/lodgings.csv.gz ] && php artisan lodgings:import --if-empty
[ -e public/storage ] || php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan event:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
