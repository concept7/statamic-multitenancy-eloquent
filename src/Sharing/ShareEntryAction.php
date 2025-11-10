<?php

namespace Concept7\StatamicMultitenancy\Sharing;

use Statamic\Entries\Entry;
use Concept7\StatamicMultitenancy\Models\Tenant;

class ShareEntryAction
{
    public function execute(Entry $sourceEntry, array $tenantIds): void
    {
        $originalTenant  = Tenant::current();
        $sourceTenantId  = $originalTenant?->id;
        $sourceSite      = $sourceEntry->locale();

        foreach ($tenantIds as $tenantId) {
            if ((string) $tenantId === (string) $sourceTenantId) {
                continue;
            }

            $targetTenant = Tenant::find($tenantId);
            if (! $targetTenant) {
                continue;
            }

            $targetTenant->makeCurrent();

            $this->cloneIntoTenantIfSlugMissing($sourceEntry, $sourceSite);
        }

        if ($originalTenant) {
            $originalTenant->makeCurrent();
        }
    }

    protected function cloneIntoTenantIfSlugMissing(Entry $sourceEntry, string $siteHandle): void
    {
        $collection = $sourceEntry->collectionHandle();
        $slug       = $sourceEntry->slug();

        $exists = Entry::query()
            ->where('collection', $collection)
            ->where('site', $siteHandle)
            ->where('slug', $slug)
            ->exists();

        if ($exists) {
            return;
        }

        $clone = Entry::make()->collection($collection);

        $clone->locale($siteHandle);

        $clone->slug($slug);

        $data = $sourceEntry->data()
            ->except(['share_to_tenants'])
            ->merge([
                'shared_clone'        => true,
                'shared_from'         => $sourceEntry->id(),
                'shared_from_tenant'  => Tenant::current()?->id,
                'shared_from_site'    => $siteHandle,
            ])
            ->all();

        $clone->data($data);

        $clone->save();

        $targetTenantId = Tenant::current()->id;
        $clone->model()->tenants()->sync([$targetTenantId]);
    }
}
