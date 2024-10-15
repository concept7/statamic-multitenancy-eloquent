<?php

namespace Concept7\StatamicMultitenancy\Models\Globals;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Globals;

class VariablesModel extends Globals\VariablesModel
{
    use IsTenantAware;
}
