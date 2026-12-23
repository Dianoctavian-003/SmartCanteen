<?php

namespace App\Support;

class Money
{

    public static function full(int $value): string
    {
        return 'Rp ' . number_format($value, 0, ',', '.');
    }

    public static function compact(int $value): string
    {
        if ($value >= 1_000_000) {
            $n = $value / 1_000_000;
            $str = rtrim(rtrim(number_format($n, 1, ',', '.'), '0'), ',');
            return 'Rp ' . $str . 'jt';
        }
        if ($value >= 10_000) {
            return 'Rp ' . round($value / 1000) . 'rb';
        }
        return self::full($value);
    }
}
