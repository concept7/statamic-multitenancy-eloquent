<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Collections;

use Illuminate\Database\Eloquent\Model;
use Statamic\Contracts\Entries\Collection as CollectionContract;
use Statamic\Eloquent\Collections\Collection as EloquentCollection;

/**
 * Keeps a collection's autosave setting in the database.
 *
 * The Eloquent driver maps revisions but not autosave: fromModel() never reads it and makeModelFromContract() never
 * writes it, so autosave cannot be turned on for a collection stored in the database. This adds the mapping both
 * ways, storing the raw value (true or an interval in ms) as the Stache does, so autosaveInterval() still applies
 * the statamic.autosave config and the Pro check.
 *
 * Drop this class and its binding once the driver ships the fix.
 *
 * @see https://github.com/statamic/eloquent-driver/pull/666
 */
class Collection extends EloquentCollection
{
    public static function fromModel(Model $model)
    {
        return parent::fromModel($model)->autosaveInterval($model->settings['autosave'] ?? null);
    }

    /**
     * The driver's toModel() calls self::makeModelFromContract(), which would skip the override below.
     */
    public function toModel()
    {
        return static::makeModelFromContract($this);
    }

    public static function makeModelFromContract(CollectionContract $source)
    {
        $model = parent::makeModelFromContract($source);
        $model->settings = [...$model->settings, 'autosave' => $source->autosave];

        return $model;
    }
}
