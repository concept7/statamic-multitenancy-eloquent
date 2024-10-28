<?php

namespace Concept7\StatamicMultitenancy;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class StatamicMultitenancyServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('statamic-multitenancy-eloquent')
            ->hasConfigFile()
            ->hasMigrations([
                'create_tenantables_table',
                'alter_tenants_table_alter_database_column',
                'alter_statamic_table_drop_uniques',
            ]);
    }
}
