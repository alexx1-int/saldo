<?php

namespace App\Support;

use Closure;

final class Money
{
    public static function minor(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', str_replace(',', '.', $amount)), 2, '');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }

    public static function rules(bool $allowZero = false, bool $optional = false): array
    {
        return ['bail', $optional ? 'nullable' : 'required', 'string', 'regex:/^\d{1,9}([.,]\d{1,2})?$/D',
            function (string $key, string $value, Closure $fail) use ($allowZero) {
                if (! $allowZero && self::minor($value) === 0) {
                    $fail('Введите сумму больше нуля.');
                }
            },
        ];
    }

    public static function format(int $minor, bool $group = true): string
    {
        $whole = intdiv(abs($minor), 100);
        $rubles = $group ? number_format($whole, 0, ',', ' ') : (string) $whole;

        return ($minor < 0 ? '−' : '').$rubles.','.sprintf('%02d', abs($minor) % 100);
    }
}
