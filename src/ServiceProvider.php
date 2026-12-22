<?php

namespace Concept7\StatamicMultitenancy;

use Concept7\StatamicMultitenancy\Eloquent\AddonSettings\AddonSettingsRepository;
use Concept7\StatamicMultitenancy\Eloquent\Collections\Collection;
use Statamic\Contracts\Addons\SettingsRepository as AddonSettingsRepositoryContract;
use Statamic\Contracts\Entries\Collection as CollectionContract;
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

        if (config('statamic.eloquent-driver.collections.driver', 'file') === 'eloquent') {
            $this->app->bind(CollectionContract::class, Collection::class);
        }
    }
}
