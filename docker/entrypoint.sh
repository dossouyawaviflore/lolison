#!/bin/sh
set -e

PORT="${PORT:-80}"
case "$PORT" in
    ''|*[!0-9]*) echo "PORT doit etre un numero de port valide (recu: '$PORT')" >&2; exit 1 ;;
esac

if [ -z "$APP_KEY" ] && [ ! -f .env ]; then
    echo "ERREUR: APP_KEY n'est pas definie (variable d'environnement Render manquante)." >&2
    exit 1
fi

sed "s/__PORT__/$PORT/g" /etc/apache2/sites-available/lolison.conf > /etc/apache2/sites-enabled/000-default.conf
echo "Listen $PORT" > /etc/apache2/ports.conf

mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/testing \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

php artisan package:discover --ansi
php artisan storage:link --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

exec apache2-foreground
