<?php

namespace Concept7\StatamicMultitenancy\Models\Fields;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Fields;

class FieldsetModel extends Fields\FieldsetModel
{
    use IsTenantAware;
}
