#!/bin/bash
set -e
U=/tmp/ip-upload
D=/var/www/vsimports
mv "$U/CheckoutController.php" "$D/app/Http/Controllers/CheckoutController.php"
mv "$U/InfinitePayWebhookController.php" "$D/app/Http/Controllers/InfinitePayWebhookController.php"
mv "$U/ConfigController.php" "$D/app/Http/Controllers/Admin/ConfigController.php"
mv "$U/InfinitePayCheckout.php" "$D/app/Services/InfinitePayCheckout.php"
mv "$U/InfinitePayPayment.php" "$D/app/Services/InfinitePayPayment.php"
mv "$U/InfinitePayClient.php" "$D/app/Services/InfinitePayClient.php"
mv "$U/web.php" "$D/routes/web.php"
mv "$U/checkout.blade.php" "$D/resources/views/checkout.blade.php"
mv "$U/checkout-pay.blade.php" "$D/resources/views/checkout-pay.blade.php"
mv "$U/config.blade.php" "$D/resources/views/admin/config.blade.php"
mv "$U/show.blade.php" "$D/resources/views/admin/orders/show.blade.php"
mv "$U/infinitepay.php" "$D/config/infinitepay.php"
mv "$U/2026_09_07_000001_add_infinitepay_to_orders.php" "$D/database/migrations/2026_09_07_000001_add_infinitepay_to_orders.php"
sed -i 's/\r$//' \
  "$D/app/Http/Controllers/CheckoutController.php" \
  "$D/app/Http/Controllers/InfinitePayWebhookController.php" \
  "$D/app/Http/Controllers/Admin/ConfigController.php" \
  "$D/app/Services/InfinitePayCheckout.php" \
  "$D/app/Services/InfinitePayPayment.php" \
  "$D/app/Services/InfinitePayClient.php" \
  "$D/routes/web.php" \
  "$D/resources/views/checkout.blade.php" \
  "$D/resources/views/checkout-pay.blade.php" \
  "$D/resources/views/admin/config.blade.php" \
  "$D/resources/views/admin/orders/show.blade.php" \
  "$D/config/infinitepay.php"
if ! grep -q '^INFINITEPAY_HANDLE=' "$D/.env"; then
  printf '\nINFINITEPAY_HANDLE=\nINFINITEPAY_BASE_URL=https://api.checkout.infinitepay.io\n' >> "$D/.env"
fi
docker exec vsimports-app php artisan migrate --force
docker exec vsimports-app php artisan config:clear
docker exec vsimports-app php artisan route:clear
docker exec vsimports-app php artisan view:clear
chmod -R 777 "$D/storage/framework/views"
echo DONE
