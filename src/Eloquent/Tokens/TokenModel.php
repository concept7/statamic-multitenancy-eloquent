<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Tokens;

use Concept7\StatamicMultitenancy\Traits\IsTenantAware;
use Statamic\Eloquent\Tokens;

class TokenModel extends Tokens\TokenModel
{
    use IsTenantAware;
}
