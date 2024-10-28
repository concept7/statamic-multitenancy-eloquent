<?php

namespace Concept7\StatamicMultitenancy\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\Models\Concerns\ImplementsTenant;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Concept7\StatamicMultitenancy\Eloquent\Sites\SiteModel;

class Tenant extends Model implements IsTenant
{
    use ImplementsTenant;
    use UsesLandlordConnection;

    public function sites(): MorphToMany
    {
        return $this->morphedByMany(SiteModel::class, 'tenantable')
            ->withPivot('data')
            ->withTimestamps()
            ->using(Tenantable::class);
    }
}
