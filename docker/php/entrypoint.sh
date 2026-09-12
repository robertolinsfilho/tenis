#!/bin/sh
set -e

cd /var/www

if [ ! -f vendor/autoload.php ]; then
  if [ "${APP_ENV}" = "production" ]; then
    composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts
  else
    composer install --no-interaction --prefer-dist --no-scripts
  fi
  composer dump-autoload --no-interaction --optimize --no-scripts
else
  composer dump-autoload --no-interaction --optimize --no-scripts
fi

if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chmod -R 777 storage bootstrap/cache || true

until php -r "new PDO('mysql:host=' . getenv('DB_HOST') . ';port=3306', getenv('DB_USERNAME'), getenv('DB_PASSWORD'));" 2>/dev/null; do
  echo "Aguardando MySQL..."
  sleep 2
done

php artisan migrate --force
php artisan db:seed --force

exec "$@"
