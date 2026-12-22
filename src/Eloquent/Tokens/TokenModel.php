<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Tokens;

use Concept7\StatamicMultitenancy\Models\Tenant;
use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Tokens;

class TokenModel extends Tokens\TokenModel
{
    use IsTenantAware;

    /**
     * The tenant scope only finds tokens linked to the current tenant, so a token
     * (such as a Live Preview token made in the CP) must be linked when it is created.
     */
    protected static function booted(): void
    {
        static::created(function (self $tokenModel): void {
            $tenant = Tenant::current();

            if (blank($tenant)) {
                return;
            }

            $tokenModel->tenants()->syncWithoutDetaching([$tenant->getKey()]);
        });
    }
}
