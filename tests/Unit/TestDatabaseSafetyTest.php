<?php

namespace Tests\Unit;

use RuntimeException;
use Tests\TestCase;

class TestDatabaseSafetyTest extends TestCase
{
    public function test_url_override_cannot_redirect_tests_to_another_database(): void
    {
        config(['database.connections.mysql.url' => 'mysql://localhost/unsafe_test_target']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Database tests are restricted to ardila_property_test');

        $this->assertSafeTestDatabase($this->app);
    }

    public function test_write_connection_cannot_redirect_tests_to_another_database(): void
    {
        config(['database.connections.mysql.write' => ['database' => 'unsafe_test_target']]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Database tests are restricted to ardila_property_test');

        $this->assertSafeTestDatabase($this->app);
    }

    public function test_non_testing_environment_is_rejected(): void
    {
        $this->app['env'] = 'local';

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Database tests require the testing environment');

        $this->assertSafeTestDatabase($this->app);
    }
}
