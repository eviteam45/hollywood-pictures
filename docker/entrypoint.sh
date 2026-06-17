#!/bin/sh
set -e

# Free hosts (e.g. Render) inject the port to listen on via $PORT. Default to 80 locally.
PORT="${PORT:-80}"
sed -ri "s/^Listen 80\$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Generate an app key at runtime if the host didn't provide one (keeps it out of git).
if [ -z "$APP_KEY" ]; then
    export APP_KEY="$(php artisan key:generate --show)"
fi

# Production caches. NOTE: no `route:cache` — routes/web.php uses closures, which can't be cached.
php artisan config:cache || true
php artisan view:cache || true

exec apache2-foreground
