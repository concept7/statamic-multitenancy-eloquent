<?php

namespace Concept7\StatamicMultitenancy\Models\Entries;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Entries;

class UuidEntryModel extends Entries\UuidEntryModel
{
    use IsTenantAware;
}
