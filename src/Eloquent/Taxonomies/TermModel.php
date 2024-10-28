<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Taxonomies;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Taxonomies;

class TermModel extends Taxonomies\TermModel
{
    use IsTenantAware;
}
