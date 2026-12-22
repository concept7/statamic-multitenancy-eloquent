<?php

namespace Concept7\StatamicMultitenancy\Tests;

use Concept7\StatamicMultitenancy\Eloquent\Collections\CollectionModel;
use Concept7\StatamicMultitenancy\Eloquent\Structures\TreeModel;
use Concept7\StatamicMultitenancy\Eloquent\Tokens\TokenModel;
use Concept7\StatamicMultitenancy\Models\Tenant;
use Concept7\StatamicMultitenancy\ServiceProvider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Multitenancy\MultitenancyServiceProvider;
use Spatie\Sluggable\SluggableServiceProvider;
use Statamic\Eloquent\ServiceProvider as EloquentDriverServiceProvider;
use Statamic\Eloquent\Structures\CollectionTree;
use Statamic\Testing\AddonTestCase;
use Statamic\Testing\Concerns\PreventsSavingStacheItemsToDisk;

class TestCase extends AddonTestCase
{
    use PreventsSavingStacheItemsToDisk;
    use RefreshDatabase;

    protected string $fakeStacheDirectory;

    protected string $addonServiceProvider = ServiceProvider::class;

    protected function setUp(): void
    {
        parent::setUp();

        Factory::guessFactoryNamesUsing(
            fn (string $modelName) => 'Concept7\\StatamicMultitenancy\\Database\\Factories\\'.class_basename($modelName).'Factory'
        );
    }

    /**
     * Statamic only binds its Stache repositories when nothing else claimed
     * them, so the Eloquent driver has to register before it. The addon's own
     * provider comes last, so its repository bindings replace the ones the
     * driver registered.
     *
     * @return array<int, string>
     */
    protected function getPackageProviders($app)
    {
        return [
            MultitenancyServiceProvider::class,
            SluggableServiceProvider::class,
            EloquentDriverServiceProvider::class,
            ...parent::getPackageProviders($app),
        ];
    }

    /**
     * The tables the tenant-aware Statamic models need, plus the tenant tables
     * themselves. Migrations are listed one by one rather than by directory
     * because the package also ships schema changes that only run on MySQL,
     * while this suite runs on SQLite.
     *
     * @return array<int, string>
     */
    protected function migrationFiles(): array
    {
        $driver = dirname(__DIR__).'/vendor/statamic/eloquent-driver/database/migrations/';
        $package = dirname(__DIR__).'/database/migrations/';

        return [
            $driver.'2024_03_07_100000_create_collections_table.php',
            $driver.'2024_03_07_100000_create_navigation_trees_table.php',
            $driver.'2024_03_07_100000_create_taxonomies_table.php',
            $driver.'2024_03_07_100000_create_terms_table.php',
            $driver.'2024_03_07_100000_create_tokens_table.php',
            $driver.'2024_07_16_100000_create_sites_table.php',
            __DIR__.'/database/migrations/2024_10_27_000000_create_tenants_table.php',
            $package.'2024_10_28_000000_create_tenantables_table.php',
            $package.'2024_10_28_100000_alter_statamic_tables_drop_uniques.php',
            $package.'2024_10_28_100000_alter_tenants_table_add_is_landlord_column.php',
            $package.'2024_10_28_100000_alter_tenants_table_add_slug_column.php',
            $package.'2024_10_28_100000_alter_tenants_table_alter_database_column.php',
            $package.'2025_12_04_100000_alter_taxonomy_terms_table_drop_unique.php',
        ];
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom($this->migrationFiles());
    }

    /**
     * The Eloquent driver decides in its register() which repositories it
     * takes over, which happens before the environment of a test is set up.
     * Its configuration therefore has to be in place even earlier.
     */
    protected function resolveApplicationConfiguration($app)
    {
        parent::resolveApplicationConfiguration($app);

        $app['config']->set('multitenancy.tenant_model', Tenant::class);

        $app['config']->set('statamic.eloquent-driver.collections', [
            'driver' => 'eloquent',
            'model' => CollectionModel::class,
        ]);

        $app['config']->set('statamic.eloquent-driver.tokens', [
            'driver' => 'eloquent',
            'model' => TokenModel::class,
        ]);

        $app['config']->set('statamic.eloquent-driver.collection_trees', [
            'driver' => 'eloquent',
            'model' => TreeModel::class,
            'tree' => CollectionTree::class,
        ]);
    }

    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('database.default', 'testing');

        $app['config']->set('statamic.editions.pro', 'pro');
    }
}
