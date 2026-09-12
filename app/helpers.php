<?php

use App\Support\Money;

if (! function_exists('brl')) {
    function brl(float|int|string|null $value): string
    {
        return Money::format((float) $value);
    }
}

if (! function_exists('pix_price')) {
    function pix_price(float|int|string|null $value): float
    {
        return Money::pix((float) $value);
    }
}

if (! function_exists('installment_price')) {
    function installment_price(float|int|string|null $value, ?int $times = null): float
    {
        return Money::installment((float) $value, $times);
    }
}

if (! function_exists('store_whatsapp')) {
    function store_whatsapp(): string
    {
        return preg_replace('/\D+/', '', (string) config('store.whatsapp')) ?: '';
    }
}

if (! function_exists('store_whatsapp_display')) {
    function store_whatsapp_display(): string
    {
        $number = store_whatsapp();

        if (str_starts_with($number, '55') && strlen($number) > 11) {
            $number = substr($number, 2);
        }

        if (strlen($number) === 11) {
            return substr($number, 0, 2).' '.substr($number, 2, 5).'-'.substr($number, 7);
        }

        return $number;
    }
}

if (! function_exists('order_status_label')) {
    function order_status_label(?string $status): string
    {
        return \App\Models\Order::STATUSES[$status] ?? ucfirst((string) $status);
    }
}
