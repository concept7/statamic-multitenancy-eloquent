<?php

namespace Concept7\StatamicMultitenancy\Traits;

use Concept7\StatamicMultitenancy\Models\Tenant;

trait CanDetachOrDelete
{
    public function delete()
    {
        $this->tenants()->detach(
            Tenant::current()->getKey()
        );

        if ($this->tenants()->count() === 0) {
            parent::delete();
        }

        return true;
    }
}
