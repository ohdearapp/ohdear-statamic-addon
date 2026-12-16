<?php

use OhDear\PhpSdk\Requests\BrokenLinks\GetBrokenLinksRequest;
use OhDear\PhpSdk\Requests\CertificateHealth\GetCertificateHealthRequest;
use OhDear\PhpSdk\Requests\Monitors\GetMonitorRequest;
use OhDear\StatamicAddon\Tests\Fixtures\OhDearApi;
use Saloon\Http\Faking\MockResponse;
use Statamic\Facades\Role;
use Statamic\Facades\User;

dataset('pages', [
    'overview' => ['oh-dear.index', ['example.com', 'Broken links found', 'Last checked']],
    'uptime' => ['oh-dear.uptime', ['99.87%', '100%', '7m']],
    'broken links' => ['oh-dear.broken-links', ['https://example.com/missing-page', 'https://example.com/blog', '404']],
    'mixed content' => ['oh-dear.mixed-content', ['http://example.com/insecure-logo.png', 'https://example.com/about']],
    'certificate health' => ['oh-dear.certificate-health', ['Example Certificate Authority', 'Example Root CA', 'Will not expire soon']],
]);

it('renders each page with data from the Oh Dear API', function (string $route, array $expected) {
    fakeOhDear();

    $content = cpContent($this->actingAs(superUser())->get(cp_route($route))->assertOk());

    expect($content)->toContain(...$expected)->not->toContain(__('oh-dear::lang.error_title'));
})->with('pages');

it('shows a missing credentials error on each page', function (string $route) {
    config()->set('oh-dear.api_key', null);
    $mockClient = fakeOhDear();

    expect(cpContent($this->actingAs(superUser())->get(cp_route($route))->assertOk()))
        ->toContain(__('oh-dear::lang.error_missing_credentials'));

    $mockClient->assertNothingSent();
})->with('pages');

it('shows an error on each page when the API fails', function (string $route) {
    failingOhDear(500);

    expect(cpContent($this->actingAs(superUser())->get(cp_route($route))->assertOk()))
        ->toContain(__('oh-dear::lang.error_unreachable'));
})->with('pages');

it('explains why Oh Dear rejected the request', function (int $status, string $message) {
    failingOhDear($status);

    expect(cpContent($this->actingAs(superUser())->get(cp_route('oh-dear.index'))->assertOk()))
        ->toContain(__("oh-dear::lang.{$message}"));
})->with([
    'invalid token' => [401, 'error_unauthorized'],
    'unknown monitor' => [404, 'error_monitor_not_found'],
    'no report yet' => [422, 'error_no_report'],
]);

it('shows an error when the monitor id is not a number', function () {
    config()->set('oh-dear.monitor_id', 'example.com');
    $mockClient = fakeOhDear();

    expect(cpContent($this->actingAs(superUser())->get(cp_route('oh-dear.index'))->assertOk()))
        ->toContain(__('oh-dear::lang.error_missing_credentials'));

    $mockClient->assertNothingSent();
});

it('does not request a report for a check that is not enabled or has not run', function (string $route, string $request, string $label) {
    $mockClient = fakeOhDear([
        GetMonitorRequest::class => MockResponse::make(OhDearApi::monitor([
            OhDearApi::check('uptime', 'succeeded'),
            OhDearApi::check('broken_links', null, enabled: false, endedAt: null),
            OhDearApi::check('certificate_health', null, enabled: true, endedAt: null),
        ])),
    ]);

    expect(cpContent($this->actingAs(superUser())->get(cp_route($route))->assertOk()))
        ->toContain(__("oh-dear::lang.{$label}"))
        ->not->toContain(__('oh-dear::lang.error_title'));

    $mockClient->assertNotSent($request);
})->with([
    'disabled check' => ['oh-dear.broken-links', GetBrokenLinksRequest::class, 'check_not_enabled'],
    'check without a run' => ['oh-dear.certificate-health', GetCertificateHealthRequest::class, 'check_not_run'],
]);

it('only shows the pages to users with the Oh Dear permission', function () {
    fakeOhDear();
    Role::make('editor')->permissions(['access cp'])->save();
    $editor = tap(User::make()->email('jane@example.com')->assignRole('editor'))->save();

    $this->actingAs($editor)
        ->get(cp_route('oh-dear.index'))
        ->assertRedirect(cp_route('index'))
        ->assertSessionHas('error');

    Role::find('editor')->addPermission('show ohdear')->save();

    $this->actingAs($editor)->get(cp_route('oh-dear.index'))->assertOk();
});

it('keeps API data out of the Vue template compiler', function () {
    fakeOhDear([
        GetBrokenLinksRequest::class => MockResponse::make([
            'data' => [[
                'status_code' => 404,
                'crawled_url' => 'https://example.com/{{ 7*7 }}',
                'relative_crawled_url' => '/{{ 7*7 }}',
                'found_on_url' => 'https://example.com/{{ 7*7 }}/page',
                'relative_found_on_url' => '/{{ 7*7 }}/page',
                'link_text' => 'Link',
                'internal' => true,
            ]],
            'meta' => ['current_page' => 1, 'last_page' => 1],
        ]),
    ]);

    $html = $this->actingAs(superUser())->get(cp_route('oh-dear.broken-links'))->assertOk()->getContent();

    $document = new DOMDocument;
    @$document->loadHTML($html);
    $textNodes = (new DOMXPath($document))->query('//div[@id="statamic"]//text()[contains(., "{{")]');

    expect($textNodes->length)->toBeGreaterThan(0);

    foreach ($textNodes as $textNode) {
        expect((new DOMXPath($document))->query('ancestor::*[@v-pre]', $textNode)->length)->toBeGreaterThan(0);
    }
});
