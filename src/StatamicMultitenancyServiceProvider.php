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
            ->hasViews()
            ->hasMigration('create_statamic_multitenancy_eloquent_table')
            ->hasCommand(StatamicMultitenancyCommand::class);
    }
}
