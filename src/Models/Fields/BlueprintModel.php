<?php

namespace Concept7\StatamicMultitenancy\Models\Fields;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Fields;

class BlueprintModel extends Fields\BlueprintModel
{
    use IsTenantAware;
}
