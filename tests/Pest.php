<?php

use Illuminate\Testing\TestResponse;
use OhDear\PhpSdk\Requests\BrokenLinks\GetBrokenLinksRequest;
use OhDear\PhpSdk\Requests\CertificateHealth\GetCertificateHealthRequest;
use OhDear\PhpSdk\Requests\Downtime\GetDowntimeRequest;
use OhDear\PhpSdk\Requests\MaintenancePeriods\StartMaintenancePeriodRequest;
use OhDear\PhpSdk\Requests\MaintenancePeriods\StopMaintenancePeriodsRequest;
use OhDear\PhpSdk\Requests\MixedContent\GetMixedContentRequest;
use OhDear\PhpSdk\Requests\Monitors\GetMonitorRequest;
use OhDear\PhpSdk\Requests\Uptime\GetUptimeRequest;
use OhDear\StatamicAddon\Tests\Fixtures\OhDearApi;
use OhDear\StatamicAddon\Tests\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Statamic\Contracts\Auth\User as UserContract;
use Statamic\Facades\User;

uses(TestCase::class)->in(__DIR__);

/** @param array<class-string, MockResponse> $overrides */
function fakeOhDear(array $overrides = []): MockClient
{
    return MockClient::global(array_merge([
        GetMonitorRequest::class => MockResponse::make(OhDearApi::monitor()),
        GetUptimeRequest::class => MockResponse::make(OhDearApi::uptime()),
        GetDowntimeRequest::class => MockResponse::make(OhDearApi::downtime()),
        GetBrokenLinksRequest::class => MockResponse::make(OhDearApi::brokenLinks()),
        GetMixedContentRequest::class => MockResponse::make(OhDearApi::mixedContent()),
        GetCertificateHealthRequest::class => MockResponse::make(OhDearApi::certificateHealth()),
        StartMaintenancePeriodRequest::class => MockResponse::make([
            'id' => 1,
            'monitor_id' => 1234,
            'name' => null,
            'starts_at' => '2026-12-16 10:00:00',
            'ends_at' => '2026-12-16 11:00:00',
        ]),
        StopMaintenancePeriodsRequest::class => MockResponse::make([], 204),
    ], $overrides));
}

function failingOhDear(int $status): MockClient
{
    return MockClient::global([
        '*' => MockResponse::make(['message' => 'Something went wrong'], $status),
    ]);
}

function superUser(): UserContract
{
    return tap(User::make()->email('john@example.com')->makeSuper())->save();
}

/**
 * Returns the HTML that Statamic renders inside the control panel shell.
 * The page also embeds every translation string as JSON, so asserting on the
 * full response would find an error message even when no error is shown.
 */
function cpContent(TestResponse $response): string
{
    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());

    $content = '';

    foreach ($document->getElementById('statamic')?->childNodes ?? [] as $node) {
        $content .= $document->saveHTML($node);
    }

    return $content;
}
