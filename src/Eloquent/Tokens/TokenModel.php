<?php

namespace Concept7\StatamicMultitenancy\Eloquent\Tokens;

use Statamic\Eloquent\Tokens;

/**
 * Tokens are not tenant aware. They are random, short-lived strings tied to a
 * session, so a tenant scope protects nothing, and it broke Live Preview: a
 * token made in the CP was not found again on the front end, and saving the
 * same token string twice hit the unique index on `tokens.token`.
 *
 * The class stays so existing `statamic.eloquent-driver.tokens.model` config
 * keeps working.
 */
class TokenModel extends Tokens\TokenModel {}
