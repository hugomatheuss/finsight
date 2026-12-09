<?php

namespace App\Documents;

use LengthException;
use RuntimeException;
use Symfony\Component\Process\Exception\ExceptionInterface;
use Symfony\Component\Process\Process;

class DigitalPdfText
{
    private const MAX_PAGES = 20;

    private const MAX_OUTPUT_BYTES = 2_000_000;

    /** @return list<string>|null */
    public function pages(string $path): ?array
    {
        if (! is_file($path)) {
            throw new RuntimeException('O arquivo privado está indisponível.');
        }

        $info = $this->run(['pdfinfo', $path]);
        if ($info === null
            || preg_match('/^Encrypted:\s+no\s*$/m', $info) !== 1
            || preg_match('/^Pages:\s+(\d+)\s*$/m', $info, $pages) !== 1
            || (int) $pages[1] > self::MAX_PAGES) {
            return null;
        }

        $text = $this->run(['pdftotext', '-enc', 'UTF-8', '-layout', $path, '-']);

        return $text === null || trim(str_replace("\f", '', $text)) === ''
            ? null
            : explode("\f", $text);
    }

    /** @param list<string> $command */
    private function run(array $command): ?string
    {
        $process = new Process($command, env: ['LC_ALL' => 'C'], timeout: 10);
        $bytes = 0;
        $limitExceeded = false;
        try {
            $process->run(function (string $type, string $chunk) use (&$bytes, &$limitExceeded): void {
                $bytes += strlen($chunk);
                if (! $limitExceeded && $bytes > self::MAX_OUTPUT_BYTES) {
                    $limitExceeded = true;
                    throw new LengthException('Limite de saída do extrator excedido.');
                }
            });
        } catch (LengthException) {
            $process->stop(0);

            return null;
        } catch (ExceptionInterface) {
            throw new RuntimeException('O extrator PDF não pôde concluir o processamento.');
        }

        if ($process->getExitCode() === 127) {
            throw new RuntimeException('O extrator PDF não está disponível.');
        }

        return $process->isSuccessful() ? $process->getOutput() : null;
    }
}
