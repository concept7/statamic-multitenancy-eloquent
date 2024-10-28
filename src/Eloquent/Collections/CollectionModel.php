<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Collections;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Collections;

class CollectionModel extends Collections\CollectionModel
{
    use IsTenantAware;
}
