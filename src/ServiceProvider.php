<?php

namespace Concept7\StatamicMultitenancy;

use Concept7\StatamicMultitenancy\Eloquent\AddonSettings\AddonSettingsRepository;
use Concept7\StatamicMultitenancy\Eloquent\Structures\CollectionTreeRepository;
use Statamic\Contracts\Addons\SettingsRepository as AddonSettingsRepositoryContract;
use Statamic\Contracts\Structures\CollectionTreeRepository as CollectionTreeRepositoryContract;
use Statamic\Providers\AddonServiceProvider;
use Statamic\Statamic;

class ServiceProvider extends AddonServiceProvider
{
    public function boot()
    {
        parent::boot();

        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'statamic-multitenancy-migrations');

        if (config('statamic.eloquent-driver.addon_settings.driver', 'file') === 'eloquent') {
            Statamic::repository(AddonSettingsRepositoryContract::class, AddonSettingsRepository::class);
        }

        if ($this->collectionTreesUseEloquentDriver()) {
            Statamic::repository(CollectionTreeRepositoryContract::class, CollectionTreeRepository::class);
        }
    }

    /**
     * The Eloquent driver moved collection trees onto their own config key;
     * an application that still carries the old `collections` keys is driven
     * by those instead.
     */
    private function collectionTreesUseEloquentDriver(): bool
    {
        $driver = config()->has('statamic.eloquent-driver.collections.tree_model')
            ? 'statamic.eloquent-driver.collections.driver'
            : 'statamic.eloquent-driver.collection_trees.driver';

        return config($driver, 'file') === 'eloquent';
    }
}
