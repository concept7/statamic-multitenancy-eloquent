<?php

namespace Concept7\StatamicMultitenancy\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Contracts\IsTenant;

trait IsTenantAware
{
    protected static function bootIsTenantAware(): void
    {
        if (app(IsTenant::class)::current()) {
            static::creating(function (Model $model) {
                $model->tenant_id = app(IsTenant::class)::current()->getKey();
            });

            static::addGlobalScope('tenant', function (Builder $builder) {
                $builder->where('tenant_id', app(IsTenant::class)::current()->getKey());
            });
        }
    }
}
