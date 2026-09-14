<?php

use Concept7\StatamicMultitenancy\Eloquent\Structures\TreeModel;
use Concept7\StatamicMultitenancy\Models\Tenant;
use Concept7\StatamicMultitenancy\Subscribers\TenantableSubscriber;
use Statamic\Facades\Site;

function makeTreeModel(): TreeModel
{
    return TreeModel::create([
        'handle' => 'employees',
        'type' => 'collection',
        'locale' => Site::default()->handle(),
        'tree' => [],
    ]);
}

it('attaches a model to the current tenant', function () {
    $tenant = Tenant::create(['name' => 'Live Cooperative', 'domain' => 'live.test']);
    $tenant->makeCurrent();

    $treeModel = makeTreeModel();

    $treeModel->tenants()->detach();

    (new TenantableSubscriber)->handle($treeModel);

    expect($treeModel->tenants()->pluck('tenants.id')->all())->toBe([$tenant->getKey()]);
});

it('leaves a model alone when no tenant is current', function () {
    $tenant = Tenant::create(['name' => 'Live Cooperative', 'domain' => 'live.test']);
    $tenant->makeCurrent();

    $treeModel = makeTreeModel();

    Tenant::forgetCurrent();

    (new TenantableSubscriber)->handle($treeModel);

    expect($treeModel->tenants()->pluck('tenants.id')->all())->toBe([$tenant->getKey()]);
});
