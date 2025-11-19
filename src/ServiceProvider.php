<?php

namespace Concept7\StatamicMultitenancy;

use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    public function boot()
    {
        parent::boot();

        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'statamic-multitenancy-migrations');
    }

    public function bootAddon()
    {

    }
}
