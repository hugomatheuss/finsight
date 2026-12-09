<?php

namespace App\Financial;

/**
 * @phpstan-type Period array{start: string, end: string}
 * @phpstan-type PrioritySummary array{count: int, positive_values: int, amount_cents: string}
 * @phpstan-type MonthlyContext array{
 *     month: string,
 *     has_account: bool,
 *     coverage: array{status: 'unknown'|'partial'|'full', periods: list<Period>},
 *     pending: array{count: int, unknown_values: int, amount_cents: string},
 *     priorities: array<string, PrioritySummary>
 * }
 * @phpstan-type Recommendation array{
 *     id: string,
 *     title: string,
 *     detail: string,
 *     href: string,
 *     action: string,
 *     count?: int,
 *     unknown_values?: int,
 *     amount_cents?: string,
 *     periods?: list<Period>
 * }
 */
final class MonthlyRecommendations
{
    /**
     * @param  MonthlyContext  $context
     * @return list<Recommendation>
     */
    public function forMonth(array $context): array
    {
        $recommendations = [];
        $pending = $context['pending'];
        if ($pending['count'] > 0) {
            $recommendation = [
                'id' => 'review_due_obligations',
                'title' => 'Revise os vencimentos em aberto',
                'detail' => 'Confira o que precisa de pagamento ou de confirmação de baixa neste mês.',
                'href' => '#monthly-due',
                'action' => 'Ver vencimentos',
                'count' => $pending['count'],
                'unknown_values' => $pending['unknown_values'],
            ];
            if ($pending['unknown_values'] < $pending['count']) {
                $recommendation['amount_cents'] = $pending['amount_cents'];
            }
            $recommendations[] = $recommendation;
        }

        $coverage = $context['coverage'];
        if ($coverage['status'] !== 'full') {
            $recommendations[] = [
                'id' => 'review_cash_coverage',
                'title' => $coverage['status'] === 'partial' ? 'Complete os dias sem extrato' : 'Registre um extrato para este mês',
                'detail' => $context['has_account']
                    ? 'Confira os extratos da conta selecionada antes de comparar o caixa do mês.'
                    : 'Vincule um extrato revisado a uma conta para acompanhar as saídas observadas.',
                'href' => '/documentos',
                'action' => 'Ver documentos',
                'periods' => $coverage['periods'],
            ];
        }

        foreach ([ExpenseImportance::Optional, ExpenseImportance::Flexible] as $importance) {
            $summary = $context['priorities'][$importance->value] ?? null;
            if ($summary === null || $summary['positive_values'] === 0) {
                continue;
            }

            $recommendations[] = [
                'id' => 'review_'.$importance->value.'_expenses',
                'title' => $importance === ExpenseImportance::Optional ? 'Revise as despesas opcionais' : 'Avalie alternativas para as despesas flexíveis',
                'detail' => $importance === ExpenseImportance::Optional
                    ? 'Veja quais despesas você ainda quer manter entre as que marcou como opcionais.'
                    : 'Compare opções de valor ou frequência nas despesas que você marcou como flexíveis.',
                'href' => $this->obligationsUrl($context['month'], $importance),
                'action' => 'Ver despesas da competência',
                'count' => $summary['positive_values'],
                'amount_cents' => $summary['amount_cents'],
            ];
        }

        $unclassified = $context['priorities'][ExpenseImportance::Unclassified->value] ?? null;
        if ($unclassified !== null && $unclassified['count'] > 0) {
            $recommendations[] = [
                'id' => 'classify_expense_importance',
                'title' => 'Indique a importância das despesas',
                'detail' => 'Classifique as despesas da competência para orientar as próximas sugestões.',
                'href' => $this->obligationsUrl($context['month'], ExpenseImportance::Unclassified),
                'action' => 'Ver despesas sem classificação',
                'count' => $unclassified['count'],
            ];
        }

        return $recommendations;
    }

    private function obligationsUrl(string $month, ExpenseImportance $importance): string
    {
        return '/dashboard?'.http_build_query(['month' => $month, 'importance' => $importance->value]);
    }
}
