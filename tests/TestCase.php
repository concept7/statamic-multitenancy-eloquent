<?php

namespace Concept7\StatamicMultitenancy\Tests;

use Concept7\StatamicMultitenancy\StatamicMultitenancyServiceProvider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        Factory::guessFactoryNamesUsing(
            fn (string $modelName) => 'Concept7\\StatamicMultitenancy\\Database\\Factories\\'.class_basename($modelName).'Factory'
        );
    }

    protected function getPackageProviders($app)
    {
        return [
            StatamicMultitenancyServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');
        config()->set('cache.default', 'file');

        $migration = include __DIR__.'/../database/migrations/alter_statamic_eloquent_table_add_tenant_id_foreign_keys.php.stub';
        $migration->up();
    }

    protected function resolveApplicationConfiguration($app)
    {
        parent::resolveApplicationConfiguration($app);

        $app['config']->set('cache.default', 'file');
        $app['config']->set('statamic.editions.pro', true);

    }
}
