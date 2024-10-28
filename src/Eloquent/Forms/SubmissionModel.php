<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Forms;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Forms;

class SubmissionModel extends Forms\SubmissionModel
{
    use IsTenantAware;
}
