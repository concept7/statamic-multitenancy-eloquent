<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Entries;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Entries;

class UuidEntryModel extends Entries\UuidEntryModel
{
    use IsTenantAware;
}
