<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Structures;

use Concept7\StatamicMultitenancy\Models\Tenant;
use Statamic\Eloquent\Structures\CollectionTreeRepository as StatamicCollectionTreeRepository;

class CollectionTreeRepository extends StatamicCollectionTreeRepository
{
    /**
     * Attach a saved collection tree to the current tenant.
     *
     * Collection trees hold the drag-and-drop order of an orderable
     * collection. Without a tenant link the tenant-scoped lookup never finds
     * the tree back, so every reorder writes another orphan row while the
     * listing keeps falling back to the old order.
     *
     * This happens here rather than on the CollectionTreeSaved event because
     * Statamic recomputes the entries' `order` column from that event: the
     * tree has to be visible to the tenant before those jobs run, which on a
     * sync queue is still during this call.
     */
    public function save($tree)
    {
        parent::save($tree);

        $tenant = Tenant::current();

        if (blank($tenant) || blank($tree->model())) {
            return;
        }

        $tree
            ->model()
            ->tenants()
            ->syncWithoutDetaching([$tenant->getKey()]);
    }
}
