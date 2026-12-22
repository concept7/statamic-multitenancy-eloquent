<?php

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

it('finds a Live Preview token again while a tenant is current', function () {
    currentTokenTenant('Live Cooperative');

    $token = Token::make(null, LivePreview::class);
    $token->save();

    expect(Token::find($token->token()))->not->toBeNull();
});

it('finds a token made while another tenant was current', function () {
    currentTokenTenant('Live Cooperative');

    $token = Token::make(null, LivePreview::class);
    $token->save();

    currentTokenTenant('Bio Cooperative');

    expect(Token::find($token->token()))->not->toBeNull();
});

it('updates the row when the same token string is saved again', function () {
    currentTokenTenant('Live Cooperative');

    Token::make('live-preview-token', LivePreview::class, ['refresh' => 1])->save();
    Token::make('live-preview-token', LivePreview::class, ['refresh' => 2])->save();

    expect(DB::table('tokens')->where('token', 'live-preview-token')->count())->toBe(1)
        ->and(Token::find('live-preview-token')->get('refresh'))->toBe(2);
});

it('does not link tokens to a tenant', function () {
    currentTokenTenant('Live Cooperative');

    Token::make(null, LivePreview::class)->save();

    expect(DB::table('tenantables')->count())->toBe(0);
});
