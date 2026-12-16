<?php

use OhDear\PhpSdk\Requests\Monitors\GetMonitorRequest;
use OhDear\StatamicAddon\Tests\Fixtures\OhDearApi;
use Saloon\Http\Faking\MockResponse;
use Statamic\Facades\Role;
use Statamic\Facades\User;
use Statamic\Widgets\Loader;

function renderWidget(): string
{
    return (string) app(Loader::class)->load('oh_dear', [])->html();
}

it('shows the status of each check', function () {
    fakeOhDear([
        GetMonitorRequest::class => MockResponse::make(OhDearApi::monitor([
            OhDearApi::check('uptime', 'failed'),
            OhDearApi::check('broken_links', 'succeeded'),
            OhDearApi::check('mixed_content', null, enabled: false, endedAt: null),
        ])),
    ]);
    $this->actingAs(superUser());

    expect(renderWidget())
        ->toContain('color="red" text="Down"')
        ->toContain('color="green" text="No broken links"')
        ->toContain('color="default" text="Not enabled"')
        ->not->toContain(__('oh-dear::lang.error_title'));
});

it('shows an error when the API fails', function () {
    failingOhDear(500);
    $this->actingAs(superUser());

    expect(renderWidget())->toContain(__('oh-dear::lang.error_unreachable'));
});

it('shows an error when the credentials are missing', function () {
    config()->set('oh-dear.api_key', '');
    $mockClient = fakeOhDear();
    $this->actingAs(superUser());

    expect(renderWidget())->toContain(__('oh-dear::lang.error_missing_credentials'));
    $mockClient->assertNothingSent();
});

it('stays hidden for users without the Oh Dear permission', function () {
    $mockClient = fakeOhDear();
    Role::make('editor')->permissions(['access cp'])->save();
    $this->actingAs(tap(User::make()->email('jane@example.com')->assignRole('editor'))->save());

    expect(renderWidget())->toBe('');
    $mockClient->assertNothingSent();
});
