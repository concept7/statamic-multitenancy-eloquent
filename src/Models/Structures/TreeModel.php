<?php

namespace Concept7\StatamicMultitenancy\Models\Structures;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Structures;

class TreeModel extends Structures\TreeModel
{
    use IsTenantAware;
}
