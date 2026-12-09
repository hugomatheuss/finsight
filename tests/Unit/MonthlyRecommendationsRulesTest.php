<?php

namespace Tests\Unit;

use App\Financial\MonthlyRecommendations;
use PHPUnit\Framework\TestCase;

class MonthlyRecommendationsRulesTest extends TestCase
{
    public function test_partial_coverage_and_known_pending_balance_are_reported_from_evidence(): void
    {
        $periods = [['start' => '2026-05-01', 'end' => '2026-05-15']];
        $result = new MonthlyRecommendations()->forMonth([
            'month' => '2026-05',
            'has_account' => true,
            'pending' => ['count' => 2, 'unknown_values' => 1, 'amount_cents' => '38000'],
            'coverage' => ['status' => 'partial', 'periods' => $periods],
            'priorities' => [],
        ]);

        $this->assertSame(['review_due_obligations', 'review_cash_coverage'], array_column($result, 'id'));
        $this->assertSame('38000', $result[0]['amount_cents']);
        $this->assertSame(1, $result[0]['unknown_values']);
        $this->assertSame($periods, $result[1]['periods']);
    }

    public function test_complete_coverage_and_essential_expenses_do_not_create_review_suggestions(): void
    {
        $result = new MonthlyRecommendations()->forMonth([
            'month' => '2026-05',
            'has_account' => true,
            'pending' => ['count' => 0, 'unknown_values' => 0, 'amount_cents' => '0'],
            'coverage' => ['status' => 'full', 'periods' => [['start' => '2026-05-01', 'end' => '2026-05-31']]],
            'priorities' => ['essential' => ['count' => 2, 'positive_values' => 2, 'amount_cents' => '153000']],
        ]);

        $this->assertSame([], $result);
    }
}
