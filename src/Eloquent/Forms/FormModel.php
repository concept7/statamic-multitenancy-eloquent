<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Forms;

use Concept7\StatamicMultitenancy\Traits\CanAttachOrCreate;
use Concept7\StatamicMultitenancy\Traits\CanDetachOrDelete;
use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Forms;

class FormModel extends Forms\FormModel
{
    use CanAttachOrCreate;
    use CanDetachOrDelete;
    use IsTenantAware;
}
