#!/bin/bash
set -e
ENV=/var/www/vsimports/.env
HANDLE=villasimportados
if grep -q '^INFINITEPAY_HANDLE=' "$ENV"; then
  sed -i "s/^INFINITEPAY_HANDLE=.*/INFINITEPAY_HANDLE=${HANDLE}/" "$ENV"
else
  printf '\nINFINITEPAY_HANDLE=%s\n' "$HANDLE" >> "$ENV"
fi
if ! grep -q '^INFINITEPAY_BASE_URL=' "$ENV"; then
  printf 'INFINITEPAY_BASE_URL=https://api.checkout.infinitepay.io\n' >> "$ENV"
fi
cd /var/www/vsimports
docker compose -f docker-compose.prod.yml up -d --force-recreate app
docker exec vsimports-app php artisan config:clear
docker exec vsimports-app php artisan view:clear
chmod -R 777 /var/www/vsimports/storage/framework/views
docker exec vsimports-app php artisan tinker --execute="echo config('infinitepay.handle') === 'villasimportados' ? 'handle_ok' : 'handle_fail';"
echo DONE
