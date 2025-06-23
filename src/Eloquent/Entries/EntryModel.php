<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Entries;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Entries;

class EntryModel extends Entries\EntryModel
{
    use IsTenantAware;

    protected $with = ['tenants'];
}
