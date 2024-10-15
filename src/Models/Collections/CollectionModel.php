<?php

namespace Concept7\StatamicMultitenancy\Models\Collections;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Collections;

class CollectionModel extends Collections\CollectionModel
{
    use IsTenantAware;
}
