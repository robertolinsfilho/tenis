<?php

namespace App\Support;

class Money
{
    public static function format(float $value): string
    {
        return 'R$ '.number_format($value, 2, ',', '.');
    }

    public static function parse(mixed $value): ?float
    {
        $raw = trim((string) $value);

        if ($raw === '') {
            return null;
        }

        $raw = str_replace(['R$', ' '], '', $raw);

        if (str_contains($raw, ',') && str_contains($raw, '.')) {
            $raw = str_replace('.', '', $raw);
            $raw = str_replace(',', '.', $raw);
        } elseif (str_contains($raw, ',')) {
            $raw = str_replace(',', '.', $raw);
        }

        if (! is_numeric($raw)) {
            return null;
        }

        return round((float) $raw, 2);
    }

    public static function pix(float $value): float
    {
        $discount = (float) config('store.pix_discount', 0.05);

        return round($value * (1 - $discount), 2);
    }

    public static function installment(float $value, ?int $times = null): float
    {
        $times = $times ?: (int) config('store.interest_free_installments', 5);

        return $times > 0 ? round($value / $times, 2) : $value;
    }

    public static function discountPercent(?float $price, ?float $compareAt): ?int
    {
        if (! $price || ! $compareAt || $compareAt <= $price) {
            return null;
        }

        return (int) round((1 - ($price / $compareAt)) * 100);
    }
}
