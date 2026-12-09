<?php

namespace App\Support;

final class Money
{
    public static function cents(string|int|float|null $amount): int
    {
        if ($amount === null || $amount === '') {
            return 0;
        }

        return (int) round(((float) $amount) * 100);
    }

    public static function string(int $cents): string
    {
        $sign = $cents < 0 ? '-' : '';
        $cents = abs($cents);

        return $sign.number_format($cents / 100, 2, '.', '');
    }

    public static function display(string|int|float|null $amount, string $symbol = '₹'): string
    {
        $cents = self::cents($amount);
        $whole = intdiv(abs($cents), 100);
        $fraction = abs($cents) % 100;
        $formatted = number_format($whole).($fraction > 0 ? '.'.str_pad((string) $fraction, 2, '0', STR_PAD_LEFT) : '');

        return ($cents < 0 ? '-' : '').$symbol.$formatted;
    }
}
