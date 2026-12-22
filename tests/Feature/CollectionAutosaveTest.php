<?php

use Concept7\StatamicMultitenancy\Eloquent\Collections\Collection as TenantCollection;
use Concept7\StatamicMultitenancy\Eloquent\Collections\CollectionModel;
use Concept7\StatamicMultitenancy\Models\Tenant;
use Statamic\Facades\Blink;
use Statamic\Facades\Collection;

beforeEach(function () {
    config(['statamic.autosave.enabled' => true, 'statamic.autosave.interval' => 5000]);

    Tenant::create(['name' => 'Autosave', 'domain' => 'autosave.test'])->makeCurrent();
});

it('binds the collection that keeps autosave', function () {
    expect(Collection::make('pages'))->toBeInstanceOf(TenantCollection::class);
});

it('saves and loads the autosave setting', function () {
    Collection::make('pages')->autosaveInterval(true)->save();
    Collection::make('news')->autosaveInterval(2000)->save();
    Collection::make('events')->save();
    Blink::flush();

    expect(CollectionModel::where('handle', 'pages')->first()->settings['autosave'])->toBeTrue()
        ->and(Collection::find('pages')->autosaveInterval())->toBe(5000)
        ->and(Collection::find('news')->autosaveInterval())->toBe(2000)
        ->and(Collection::find('events')->autosaveInterval())->toBeNull();
});
