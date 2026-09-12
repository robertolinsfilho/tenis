<?php

return [
    'handle' => env('INFINITEPAY_HANDLE'),
    'base_url' => env('INFINITEPAY_BASE_URL', 'https://api.checkout.infinitepay.io'),
    'timeout' => 20,
    'test' => filter_var(env('INFINITEPAY_TEST', false), FILTER_VALIDATE_BOOL),
];
