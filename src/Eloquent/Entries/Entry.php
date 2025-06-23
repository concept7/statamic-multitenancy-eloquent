<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Entries;

use Illuminate\Database\Eloquent\Model;
use Spatie\Multitenancy\Contracts\IsTenant;
use Statamic\Eloquent\Entries\Entry as EloquentEntry;

class Entry extends EloquentEntry
{
    public static function fromModel(Model $model)
    {
        $entry = parent::fromModel($model);

        $entry->data['original_tenant'] = $model->tenants()->whereNot('id', app(IsTenant::class)::current()->getKey())->first();

        return $entry;
    }
}
