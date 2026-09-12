<?php

require '/var/www/vendor/autoload.php';

$app = require '/var/www/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo 'key_len='.strlen((string) config('pagbank.public_key')).PHP_EOL;
echo 'sandbox='.(config('pagbank.sandbox') ? 'yes' : 'no').PHP_EOL;
echo 'token='.(config('pagbank.token') ? 'yes' : 'no').PHP_EOL;
echo 'card_ready='.(config('pagbank.token') && config('pagbank.public_key') ? 'yes' : 'no').PHP_EOL;
