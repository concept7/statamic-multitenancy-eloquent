<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Fields;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Fields;

class FieldsetModel extends Fields\FieldsetModel
{
    use IsTenantAware;
}
