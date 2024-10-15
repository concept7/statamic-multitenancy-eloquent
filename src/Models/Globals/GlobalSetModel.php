<?php

namespace Concept7\StatamicMultitenancy\Models\Globals;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Globals;

class GlobalSetModel extends Globals\GlobalSetModel
{
    use IsTenantAware;
}
