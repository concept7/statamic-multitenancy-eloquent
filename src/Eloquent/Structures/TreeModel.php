<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Structures;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Structures;

class TreeModel extends Structures\TreeModel
{
    use IsTenantAware;
}
