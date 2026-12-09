<?php

namespace Tests\Unit;

use App\Support\BrlAmount;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class BrlAmountTest extends TestCase
{
    #[DataProvider('validAmounts')]
    public function test_amount_is_represented_exactly_in_cents(?string $amount, ?int $expected): void
    {
        $this->assertSame($expected, BrlAmount::cents($amount));
    }

    /** @return array<string, array{?string, ?int}> */
    public static function validAmounts(): array
    {
        return [
            'missing' => [null, null],
            'zero' => ['0', 0],
            'no fraction' => ['380', 38000],
            'one decimal' => ['4,5', 450],
            'comma separator' => ['380,01', 38001],
            'dot separator' => ['380.10', 38010],
            'maximum precision' => ['999999999999,99', 99999999999999],
        ];
    }

    #[DataProvider('invalidAmounts')]
    public function test_invalid_amount_is_rejected(string $amount): void
    {
        $this->expectException(InvalidArgumentException::class);

        BrlAmount::cents($amount);
    }

    /** @return list<array{string}> */
    public static function invalidAmounts(): array
    {
        return [[''], ['12,345'], ['-1'], ['1.000,00'], ['1e2'], ['1000000000000']];
    }
}
