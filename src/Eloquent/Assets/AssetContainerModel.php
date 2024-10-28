<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Assets;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Assets;

class AssetContainerModel extends Assets\AssetContainerModel
{
    use IsTenantAware;
}
