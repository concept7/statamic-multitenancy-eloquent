<?php

namespace Concept7\StatamicMultitenancy\Models\Assets;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Assets;

class AssetContainerModel extends Assets\AssetContainerModel
{
    use IsTenantAware;
}
