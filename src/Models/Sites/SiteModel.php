<?php

namespace Concept7\StatamicMultitenancy\Models\Sites;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Sites;

class SiteModel extends Sites\SiteModel
{
    use IsTenantAware;
}
