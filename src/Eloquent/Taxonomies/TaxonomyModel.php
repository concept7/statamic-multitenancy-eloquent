<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Taxonomies;

use Concept7\StatamicMultitenancy\Traits\CanAttachOrCreate;
use Concept7\StatamicMultitenancy\Traits\CanDetachOrDelete;
use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Taxonomies;

class TaxonomyModel extends Taxonomies\TaxonomyModel
{
    use CanAttachOrCreate;
    use CanDetachOrDelete;
    use IsTenantAware;
}
