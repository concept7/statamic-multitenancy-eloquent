<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Globals;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Globals;

class GlobalSetModel extends Globals\GlobalSetModel
{
    use IsTenantAware;
}
