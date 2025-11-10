<?php

namespace Concept7\StatamicMultitenancy\Sharing\Listeners;

use Concept7\StatamicMultitenancy\Sharing\ShareEntryAction;
use Statamic\Events\EntrySaved;

class ShareEntryWithTenants
{
    public function handle(EntrySaved $event): void
    {
        $entry = $event->entry;

        if (! in_array($entry->collectionHandle(), ['events', 'articles'])) {
            return;
        }

        if ($entry->get('shared_clone')) {
            return;
        }

        $targets = (array) ($entry->get('share_to_tenants') ?? []);

        if (empty($targets) && $entry->origin()) {
            $targets = (array) ($entry->origin()->get('share_to_tenants') ?? []);
        }

        if (empty($targets)) {
            return;
        }
        app(ShareEntryAction::class)->execute($entry, $targets);
    }
}
