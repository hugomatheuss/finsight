<?php

namespace Tests\Support;

final class SyntheticPdf
{
    public static function bill(bool $corrected = false): string
    {
        return self::fromLines([
            'BOLETO CONDOMINIO FINSIGHT',
            'COBRANCA INDIVIDUAL',
            'COMPETENCIA: 2026-04',
            'VENCIMENTO: 2026-05-10',
            'VALOR INDIVIDUAL: '.($corrected ? '390,00' : '380,00'),
            'COMPONENTE: Cota | '.($corrected ? '350,00' : '340,00'),
            'COMPONENTE: Fundo de reserva | 40,00',
            'BALANCETE COLETIVO',
            'VALOR INDIVIDUAL: 18000,00',
            'COMPONENTE: Quadro coletivo | 18000,00',
        ]);
    }

    public static function statement(): string
    {
        return self::fromLines([
            'EXTRATO CONTA FINSIGHT',
            'COBERTURA: 2026-05-01 | 2026-05-15',
            'LANCAMENTO: 2026-05-08 | DEBITO | EFETIVADO | 380,00 | MOV-A | Condominio Exemplo',
            'LANCAMENTO: 2026-05-10 | DEBITO | AGENDADO | 23,00 | MOV-B | Despesa Exemplo',
            'LANCAMENTO: 2026-05-XX | DEBITO | EFETIVADO | | | Linha incompleta',
        ]);
    }

    /** @param list<string> $lines */
    public static function fromLines(array $lines): string
    {
        $text = "BT\n/F1 10 Tf\n35 750 Td\n14 TL\n";
        foreach ($lines as $line) {
            $text .= '('.strtr($line, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']).") Tj\nT*\n";
        }
        $text .= "ET\n";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 650 792] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>',
            '<< /Length '.strlen($text)." >>\nstream\n".$text.'endstream',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $xref = strlen($pdf);
        $size = count($objects) + 1;
        $pdf .= "xref\n0 $size\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Size $size /Root 1 0 R >>\nstartxref\n$xref\n%%EOF\n";
    }
}
