#!/bin/bash
set -e
D=/var/www/vsimports
U=/tmp/ip-test
mv "$U/CheckoutController.php" "$D/app/Http/Controllers/CheckoutController.php"
mv "$U/InfinitePayClient.php" "$D/app/Services/InfinitePayClient.php"
mv "$U/infinitepay.php" "$D/config/infinitepay.php"
mv "$U/web.php" "$D/routes/web.php"
mv "$U/checkout.blade.php" "$D/resources/views/checkout.blade.php"
mv "$U/checkout-pay.blade.php" "$D/resources/views/checkout-pay.blade.php"
mv "$U/ConfigController.php" "$D/app/Http/Controllers/Admin/ConfigController.php"
mv "$U/config.blade.php" "$D/resources/views/admin/config.blade.php"
sed -i 's/\r$//' \
  "$D/app/Http/Controllers/CheckoutController.php" \
  "$D/app/Services/InfinitePayClient.php" \
  "$D/config/infinitepay.php" \
  "$D/routes/web.php" \
  "$D/resources/views/checkout.blade.php" \
  "$D/resources/views/checkout-pay.blade.php" \
  "$D/app/Http/Controllers/Admin/ConfigController.php" \
  "$D/resources/views/admin/config.blade.php"
if grep -q '^INFINITEPAY_TEST=' "$D/.env"; then
  sed -i 's/^INFINITEPAY_TEST=.*/INFINITEPAY_TEST=true/' "$D/.env"
else
  printf '\nINFINITEPAY_TEST=true\n' >> "$D/.env"
fi
docker exec vsimports-app php artisan config:clear
docker exec vsimports-app php artisan route:clear
docker exec vsimports-app php artisan view:clear
chmod -R 777 "$D/storage/framework/views"
docker exec vsimports-app php artisan tinker --execute="echo config('infinitepay.test') ? 'test_on' : 'test_off';"
echo DONE
