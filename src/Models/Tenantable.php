<?php

namespace Concept7\StatamicMultitenancy\Models;

use Illuminate\Database\Eloquent\Relations\MorphPivot;

class Tenantable extends MorphPivot
{
    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }
}
