<?php

use Concept7\StatamicMultitenancy\Eloquent\Structures\TreeModel;
use Concept7\StatamicMultitenancy\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Statamic\Contracts\Structures\CollectionTreeRepository as CollectionTreeRepositoryContract;
use Statamic\Facades\Blink;
use Statamic\Facades\Collection;
use Statamic\Facades\Site;

function switchToTenant(string $name): Tenant
{
    $tenant = Tenant::firstOrCreate([
        'name' => $name,
        'domain' => Str::slug($name).'.test',
    ]);

    $tenant->makeCurrent();

    Blink::flush();

    return $tenant;
}

function makeOrderableEmployeesCollection(): void
{
    Collection::make('employees')
        ->structureContents([
            'root' => false,
            'max_depth' => 1,
        ])
        ->save();
}

function saveEmployeesTree(array $tree): void
{
    $collectionTree = app(app('statamic.eloquent.collections.tree'))
        ->handle('employees')
        ->locale(Site::default()->handle())
        ->tree($tree);

    app(CollectionTreeRepositoryContract::class)->save($collectionTree);
}

function findEmployeesTree(): mixed
{
    Blink::flush();

    return app(CollectionTreeRepositoryContract::class)->find('employees', Site::default()->handle());
}

it('attaches every tree the eloquent driver writes to the current tenant', function () {
    $tenant = switchToTenant('Live Cooperative');

    $navigationTree = TreeModel::create([
        'handle' => 'main',
        'type' => 'nav',
        'locale' => Site::default()->handle(),
        'tree' => [],
    ]);

    expect($navigationTree->tenants()->pluck('tenants.id')->all())->toBe([$tenant->getKey()]);
});

it('attaches a saved collection tree to the current tenant', function () {
    $tenant = switchToTenant('Live Cooperative');
    makeOrderableEmployeesCollection();

    saveEmployeesTree([
        ['entry' => 'second'],
        ['entry' => 'first'],
    ]);

    expect(findEmployeesTree())
        ->not->toBeNull()
        ->and(DB::table('tenantables')->where('tenantable_type', TreeModel::class)->pluck('tenant_id')->all())
        ->toBe([$tenant->getKey()]);
});

it('keeps reordering the same tree instead of writing another orphan row', function () {
    switchToTenant('Live Cooperative');
    makeOrderableEmployeesCollection();

    saveEmployeesTree([['entry' => 'first'], ['entry' => 'second']]);

    $reorderedTree = findEmployeesTree()->model();

    saveEmployeesTree([['entry' => 'second'], ['entry' => 'first']]);

    expect(findEmployeesTree()->model()->getKey())
        ->toBe($reorderedTree->getKey())
        ->and(DB::table('trees')->where('handle', 'employees')->count())
        ->toBe(1)
        ->and(DB::table('tenantables')->where('tenantable_type', TreeModel::class)->count())
        ->toBe(1);
});

it('does not find a collection tree saved by another tenant', function () {
    switchToTenant('Live Cooperative');
    makeOrderableEmployeesCollection();
    saveEmployeesTree([['entry' => 'first']]);

    expect(findEmployeesTree())->not->toBeNull();

    switchToTenant('Bio Cooperative');

    expect(findEmployeesTree())->toBeNull();
});

it('gives every tenant its own collection tree', function () {
    $live = switchToTenant('Live Cooperative');
    makeOrderableEmployeesCollection();
    saveEmployeesTree([['entry' => 'first']]);

    $liveTree = findEmployeesTree()->model();

    $bio = switchToTenant('Bio Cooperative');
    makeOrderableEmployeesCollection();
    saveEmployeesTree([['entry' => 'second']]);

    $bioTree = findEmployeesTree()->model();

    expect($bioTree->getKey())
        ->not->toBe($liveTree->getKey())
        ->and(DB::table('trees')->where('handle', 'employees')->count())
        ->toBe(2)
        ->and($liveTree->tenants()->pluck('tenants.id')->all())
        ->toBe([$live->getKey()])
        ->and($bioTree->tenants()->pluck('tenants.id')->all())
        ->toBe([$bio->getKey()]);
});

it('saves a collection tree without a tenant link when no tenant is current', function () {
    switchToTenant('Live Cooperative');
    makeOrderableEmployeesCollection();

    Tenant::forgetCurrent();

    saveEmployeesTree([['entry' => 'first']]);

    expect(findEmployeesTree())
        ->not->toBeNull()
        ->and(DB::table('tenantables')->where('tenantable_type', TreeModel::class)->count())
        ->toBe(0);
});
