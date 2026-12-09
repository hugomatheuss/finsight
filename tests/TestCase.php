<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Features;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }

    protected function refreshApplication(): void
    {
        parent::refreshApplication();

        // This runs before Laravel's database refresh traits.
        $connection = DB::connection();

        if (! $this->app->environment('testing')
            || $connection->getDriverName() !== 'pgsql'
            || $connection->getDatabaseName() !== 'finsight_test'
            || $connection->getConfig('username') !== 'finsight_test') {
            throw new RuntimeException('Os testes requerem a conexão PostgreSQL dedicada finsight_test.');
        }
    }
}
