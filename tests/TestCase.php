<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\ConfigurationUrlParser;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $application = parent::createApplication();
        $this->assertSafeTestDatabase($application);

        return $application;
    }

    protected function assertSafeTestDatabase(Application $application): void
    {
        $connectionName = $application['config']->get('database.default');
        $configuration = (new ConfigurationUrlParser)->parseConfiguration(
            $application['config']->get('database.connections.'.$connectionName, []),
        );

        if (! $application->environment('testing') || $application->configurationIsCached()) {
            throw new RuntimeException('Database tests require the testing environment without cached configuration.');
        }

        foreach (['read', 'write'] as $mode) {
            $resolved = array_merge($configuration, $configuration[$mode] ?? []);
            if (($resolved['driver'] ?? null) !== 'mysql' || ($resolved['database'] ?? null) !== 'ardila_property_test') {
                throw new RuntimeException('Database tests are restricted to ardila_property_test; no test migrations were started.');
            }
        }
    }
}
