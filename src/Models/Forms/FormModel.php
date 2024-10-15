<?php

namespace Concept7\StatamicMultitenancy\Models\Forms;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Forms;

class FormModel extends Forms\FormModel
{
    use IsTenantAware;
}
