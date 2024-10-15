<?php

namespace Concept7\StatamicMultitenancy\Models\Taxonomies;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Taxonomies;

class TaxonomyModel extends Taxonomies\TaxonomyModel
{
    use IsTenantAware;
}
