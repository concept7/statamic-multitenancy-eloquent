<?php

namespace Concept7\StatamicMultitenancy\Models\Assets;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Assets;

class AssetModel extends Assets\AssetModel
{
    use IsTenantAware;
}
