<?php

namespace App\Documents;

use App\Support\BrlAmount;

/**
 * @phpstan-type Position array{page: int, line: int}
 * @phpstan-type Field array{value: string|int, source: Position}
 * @phpstan-type Component array{label: string, amount_cents: int, source: Position}
 * @phpstan-type Movement array{date: string, status: 'posted'|'scheduled', amount_cents: int, reference: string, description: string, source: Position}
 * @phpstan-type Extraction array{kind: 'bill'|'statement', fields: array<string, Field>, components: list<Component>, movements: list<Movement>, unreadable_rows: int}
 */
class SyntheticDocumentParser
{
    /**
     * @param  list<string>  $pages
     * @return Extraction|null
     */
    public function parse(array $pages): ?array
    {
        $title = trim(explode("\n", ltrim($pages[0] ?? ''), 2)[0]);
        $kind = match ($title) {
            'BOLETO CONDOMINIO FINSIGHT' => 'bill',
            'EXTRATO CONTA FINSIGHT' => 'statement',
            default => null,
        };

        if ($kind === null) {
            return null;
        }

        $result = ['kind' => $kind, 'fields' => [], 'components' => [], 'movements' => [], 'unreadable_rows' => 0];
        $individual = false;

        foreach ($pages as $pageIndex => $page) {
            foreach (explode("\n", $page) as $lineIndex => $text) {
                $line = trim($text);
                $source = ['page' => $pageIndex + 1, 'line' => $lineIndex + 1];

                if ($kind === 'bill') {
                    if ($line === 'BALANCETE COLETIVO') {
                        return $result;
                    }
                    if ($line === 'COBRANCA INDIVIDUAL') {
                        $individual = true;

                        continue;
                    }
                    if ($individual) {
                        $this->readBillLine($result, $line, $source);
                    }
                } else {
                    $this->readStatementLine($result, $line, $source);
                }
            }
        }

        return $result;
    }

    /**
     * @param  Extraction  $result
     * @param  Position  $source
     */
    private function readBillLine(array &$result, string $line, array $source): void
    {
        [$key, $value] = array_pad(explode(':', $line, 2), 2, '');
        $value = trim($value);

        $field = match ($key) {
            'COMPETENCIA' => $this->validDate($value.'-01') ? ['competence', $value] : null,
            'VENCIMENTO' => $this->validDate($value) ? ['due_date', $value] : null,
            'VALOR INDIVIDUAL' => preg_match(BrlAmount::PATTERN, $value) === 1
                ? ['amount_cents', BrlAmount::cents($value)] : null,
            default => null,
        };

        if ($field !== null) {
            $result['fields'][$field[0]] ??= ['value' => $field[1], 'source' => $source];
        }

        if ($key === 'COMPONENTE') {
            [$label, $amount] = array_pad(array_map(trim(...), explode('|', $value, 2)), 2, '');
            if ($label !== '' && preg_match(BrlAmount::PATTERN, $amount) === 1) {
                $result['components'][] = ['label' => $label, 'amount_cents' => BrlAmount::cents($amount), 'source' => $source];
            }
        }
    }

    /**
     * @param  Extraction  $result
     * @param  Position  $source
     */
    private function readStatementLine(array &$result, string $line, array $source): void
    {
        [$key, $value] = array_pad(explode(':', $line, 2), 2, '');

        if ($key === 'COBERTURA') {
            [$start, $end] = array_pad(array_map(trim(...), explode('|', $value, 2)), 2, '');
            if ($this->validDate($start) && $this->validDate($end) && $start <= $end) {
                $result['fields']['coverage_start'] = ['value' => $start, 'source' => $source];
                $result['fields']['coverage_end'] = ['value' => $end, 'source' => $source];
            }
        }

        if ($key !== 'LANCAMENTO') {
            return;
        }

        [$date, $type, $status, $value, $reference, $description] = array_pad(array_map(trim(...), explode('|', $value, 6)), 6, '');
        $state = match ($status) {
            'EFETIVADO' => 'posted',
            'AGENDADO' => 'scheduled',
            default => null,
        };

        if (! $this->validDate($date) || $type !== 'DEBITO' || $state === null || preg_match(BrlAmount::PATTERN, $value) !== 1) {
            $result['unreadable_rows']++;

            return;
        }

        $result['movements'][] = [
            'date' => $date,
            'status' => $state,
            'amount_cents' => BrlAmount::cents($value),
            'reference' => $reference,
            'description' => $description,
            'source' => $source,
        ];
    }

    private function validDate(string $value): bool
    {
        return preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $value, $parts) === 1
            && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }
}
