<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Forms;

use Concept7\StatamicMultitenancy\Traits\CanDetachOrDelete;
use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Forms;

class FormModel extends Forms\FormModel
{
    /*
    |
    | This Trait is added for now, because there are form used
    | by multiple tenants and we want to avoid cascade deletes
    |
    */
    use CanDetachOrDelete;

    use IsTenantAware;
}
