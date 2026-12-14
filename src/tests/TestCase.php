<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUpTraits()
    {
        $this->assertSafeTestDatabase();

        return parent::setUpTraits();
    }

    protected function assertSafeTestDatabase(): void
    {
        if (
            ! $this->app->environment('testing') ||
            config('database.default') !== 'mysql' ||
            config('database.connections.mysql.host') !== 'mysql' ||
            config('database.connections.mysql.database') !== 'laravel_db' ||
            config('database.connections.mysql.username') !== 'laravel_test_user' ||
            ! empty(config('database.connections.mysql.url'))
        ) {
            throw new RuntimeException(
                'Unsafe test database configuration. Tests aborted.'
            );
        }
    }
}
