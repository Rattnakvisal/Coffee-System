#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# The vendor volume survives image rebuilds and can predate new dependencies.
if [ ! -f vendor/autoload.php ] || ! sha256sum --check --status vendor/.composer-inputs.sha256 2>/dev/null; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
    sha256sum composer.json composer.lock > vendor/.composer-inputs.sha256
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache || true
chmod -R ug+rwx storage bootstrap/cache || true

if [ -f .env ] && grep -Eq "^APP_KEY=[[:space:]]*$" .env; then
    php artisan key:generate --force || true
fi

exec "$@"
