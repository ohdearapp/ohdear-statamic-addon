<?php

use OhDear\PhpSdk\Requests\MaintenancePeriods\StartMaintenancePeriodRequest;
use OhDear\PhpSdk\Requests\MaintenancePeriods\StopMaintenancePeriodsRequest;

it('starts and stops a maintenance period', function (string $state, string $request) {
    $mockClient = fakeOhDear();

    $this->artisan('statamic:ohdear:maintenance', ['state' => $state])->assertSuccessful();

    $mockClient->assertSentCount(1);
    $mockClient->assertSent($request);
})->with([
    'start' => ['start', StartMaintenancePeriodRequest::class],
    'stop' => ['stop', StopMaintenancePeriodsRequest::class],
]);

it('rejects an unknown state', function () {
    $mockClient = fakeOhDear();

    $this->artisan('statamic:ohdear:maintenance', ['state' => 'pause'])->assertExitCode(2);

    $mockClient->assertNothingSent();
});

it('fails when Oh Dear cannot be reached', function () {
    failingOhDear(500);

    $this->artisan('statamic:ohdear:maintenance', ['state' => 'start'])->assertFailed();
});
