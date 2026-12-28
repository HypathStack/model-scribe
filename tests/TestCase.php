<?php

namespace HypathBel\ModelScribe\Tests;

use HypathBel\ModelScribe\ModelScribeServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        return [
            ModelScribeServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app): void
    {
        // DB_DRIVER=mysql or pgsql runs the suite against a real server.
        $driver = getenv('DB_DRIVER') ?: 'testing';

        if ($driver !== 'testing') {
            config()->set("database.connections.{$driver}", array_merge(config("database.connections.{$driver}"), [
                'host' => getenv('DB_HOST') ?: '127.0.0.1',
                'port' => getenv('DB_PORT'),
                'database' => getenv('DB_DATABASE'),
                'username' => getenv('DB_USERNAME'),
                'password' => getenv('DB_PASSWORD'),
            ]));
        }

        config()->set('database.default', $driver);

        // Register the package migration so RefreshDatabase can migrate it.
        \Orchestra\Testbench\load_migration_paths($app, __DIR__.'/../database/migrations');
    }
}
