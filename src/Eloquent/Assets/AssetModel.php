<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Assets;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Assets;

class AssetModel extends Assets\AssetModel
{
    use IsTenantAware;
}
