<?php

namespace Concept7\StatamicMultitenancy\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Concept7\StatamicMultitenancy\StatamicMultitenancy
 */
class StatamicMultitenancy extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Concept7\StatamicMultitenancy\StatamicMultitenancy::class;
    }
}
