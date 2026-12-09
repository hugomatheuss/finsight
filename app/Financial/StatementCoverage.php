<?php

namespace App\Financial;

use DateTimeImmutable;

final class StatementCoverage
{
    /**
     * @param  list<array{start: string, end: string}>  $periods
     * @return array{status: 'unknown'|'partial'|'full', periods: list<array{start: string, end: string}>}
     */
    public static function forMonth(string $start, string $end, array $periods): array
    {
        usort($periods, fn (array $left, array $right) => $left['start'] <=> $right['start']);
        $merged = [];

        foreach ($periods as $period) {
            $from = max($start, $period['start']);
            $until = min($end, $period['end']);
            if ($from > $until) {
                continue;
            }

            $last = array_key_last($merged);
            if ($last !== null && $from <= new DateTimeImmutable($merged[$last]['end'])->modify('+1 day')->format('Y-m-d')) {
                $merged[$last]['end'] = max($until, $merged[$last]['end']);

                continue;
            }

            $merged[] = ['start' => $from, 'end' => $until];
        }

        return [
            'status' => match (true) {
                $merged === [] => 'unknown',
                $merged === [['start' => $start, 'end' => $end]] => 'full',
                default => 'partial',
            },
            'periods' => $merged,
        ];
    }
}
