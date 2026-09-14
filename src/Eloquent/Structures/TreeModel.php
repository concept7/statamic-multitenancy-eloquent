<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Structures;

use Concept7\StatamicMultitenancy\Models\Tenant;
use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Structures;

class TreeModel extends Structures\TreeModel
{
    use IsTenantAware;

    protected static function booted(): void
    {
        static::created(function (self $treeModel): void {
            $tenant = Tenant::current();

            if (blank($tenant)) {
                return;
            }

            $treeModel->tenants()->syncWithoutDetaching([$tenant->getKey()]);
        });
    }
}
