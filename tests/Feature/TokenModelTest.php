<?php

use Concept7\StatamicMultitenancy\Eloquent\Tokens\TokenModel;
use Concept7\StatamicMultitenancy\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Statamic\Facades\Token;
use Statamic\Tokens\Handlers\LivePreview;

function currentTokenTenant(string $name): Tenant
{
    $tenant = Tenant::firstOrCreate([
        'name' => $name,
        'domain' => Str::slug($name).'.test',
    ]);

    $tenant->makeCurrent();

    return $tenant;
}

it('finds a Live Preview token again in the tenant that made it', function () {
    $tenant = currentTokenTenant('Live Cooperative');

    $token = Token::make(null, LivePreview::class);
    $token->save();

    expect(Token::find($token->token()))
        ->not->toBeNull()
        ->and(DB::table('tenantables')->where('tenantable_type', TokenModel::class)->pluck('tenant_id')->all())
        ->toBe([$tenant->getKey()]);
});

it('does not find a token made by another tenant', function () {
    currentTokenTenant('Live Cooperative');

    $token = Token::make(null, LivePreview::class);
    $token->save();

    currentTokenTenant('Bio Cooperative');

    expect(Token::find($token->token()))->toBeNull();
});

it('saves a token without a tenant link when no tenant is current', function () {
    $token = Token::make(null, LivePreview::class);
    $token->save();

    expect(Token::find($token->token()))
        ->not->toBeNull()
        ->and(DB::table('tenantables')->where('tenantable_type', TokenModel::class)->count())
        ->toBe(0);
});
