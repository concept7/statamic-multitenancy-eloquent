<?php

namespace Concept7\StatamicMultitenancy\Models\Tokens;

use Concept7\StatamicMultitenancy\Models\Concerns\IsTenantAware;
use Statamic\Eloquent\Tokens;

class TokenModel extends Tokens\TokenModel
{
    use IsTenantAware;
}
