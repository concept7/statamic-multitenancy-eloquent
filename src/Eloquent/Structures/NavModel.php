<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Structures;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Structures;

class NavModel extends Structures\NavModel
{
    use IsTenantAware;
}
