<?php

namespace Concept7\StatamicMultitenancy;

use Concept7\StatamicMultitenancy\Commands\StatamicMultitenancyCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class StatamicMultitenancyServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('statamic-multitenancy-eloquent')
            ->hasConfigFile()
            ->hasMigrations([
                'alter_statamic_eloquent_table_add_tenant_id_foreign_keys',
                'alter_users_table_add_tenant_id_foreign_keys'
            ]);
    }
}
