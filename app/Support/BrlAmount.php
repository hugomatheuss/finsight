<?php

namespace App\Support;

use InvalidArgumentException;

final class BrlAmount
{
    public const PATTERN = '/\A[0-9]{1,12}(?:[,.][0-9]{1,2})?\z/';

    /** @return ($amount is null ? null : int) */
    public static function cents(?string $amount): ?int
    {
        if ($amount === null) {
            return null;
        }

        if (preg_match(self::PATTERN, $amount) !== 1) {
            throw new InvalidArgumentException('Valor em reais inválido.');
        }

        $parts = explode('.', str_replace(',', '.', $amount), 2);

        return (int) ($parts[0].str_pad($parts[1] ?? '', 2, '0'));
    }
}
