<?php

namespace Concept7\StatamicMultitenancy\Eloquent\AddonSettings;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\AddonSettings;

class AddonSettingsModel extends AddonSettings\AddonSettingsModel
{
    use IsTenantAware;

    protected $primaryKey = 'id';

    protected $keyType = 'int';
}
