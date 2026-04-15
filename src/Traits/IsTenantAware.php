<?php

namespace Concept7\StatamicMultitenancy\Traits;

use Concept7\StatamicMultitenancy\Eloquent\Taxonomies\TaxonomyModel;
use Concept7\StatamicMultitenancy\Models\Tenant;
use Concept7\StatamicMultitenancy\Models\Tenantable;
use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait IsTenantAware
{
    public function tenants(): MorphToMany
    {
        return $this
            ->morphToMany(Tenant::class, 'tenantable')
            ->withPivot('data')
            ->withTimestamps()
            ->using(Tenantable::class);
    }

    protected static function bootIsTenantAware(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (Tenant::current() && ! static::shouldBypassTenantScope()) {
                $builder
                    ->whereHas('tenants', function (Builder $query) {
                        $query->where('tenant_id', Tenant::current()->getKey());
                    });

                if (in_array(Authenticatable::class, class_uses_recursive(self::class))) {
                    $builder->orWhere('super', true);
                }
            }
        });
    }

    /**
     * Bypass the tenant scope for taxonomies in the CP.
     *
     * Taxonomies are structural definitions that may be shared across tenants.
     * The CP needs to resolve all taxonomies for term fields, even if the
     * taxonomy isn't linked to the current tenant.
     */
    protected static function shouldBypassTenantScope(): bool
    {
        if (! is_a(static::class, TaxonomyModel::class, true)) {
            return false;
        }

        return ! app()->runningInConsole()
            && function_exists('request')
            && request()
            && request()->is(config('statamic.cp.route', 'cp').'*');
    }
}
