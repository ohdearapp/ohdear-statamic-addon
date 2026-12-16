<?php

use OhDear\PhpSdk\Requests\MaintenancePeriods\StartMaintenancePeriodRequest;
use OhDear\PhpSdk\Requests\MaintenancePeriods\StopMaintenancePeriodsRequest;
use Saloon\Http\Request;

beforeEach(function () {
    config()->set('oh-dear.auto_maintenance', true);
});

afterEach(function () {
    if (app()->isDownForMaintenance()) {
        app()->maintenanceMode()->deactivate();
    }
});

it('starts a maintenance period when the application goes down', function () {
    $mockClient = fakeOhDear();

    $this->artisan('down')->assertSuccessful();

    $mockClient->assertSent(fn (Request $request) => $request instanceof StartMaintenancePeriodRequest
        && $request->resolveEndpoint() === '/monitors/1234/start-maintenance');
    $mockClient->assertNotSent(StopMaintenancePeriodsRequest::class);
});

it('stops the maintenance period when the application comes back up', function () {
    $mockClient = fakeOhDear();
    $this->artisan('down');

    $this->artisan('up')->assertSuccessful();

    $mockClient->assertSent(fn (Request $request) => $request instanceof StopMaintenancePeriodsRequest
        && $request->resolveEndpoint() === '/monitors/1234/stop-maintenance');
});

it('does nothing when auto maintenance is disabled', function () {
    config()->set('oh-dear.auto_maintenance', false);
    $mockClient = fakeOhDear();

    $this->artisan('down')->assertSuccessful();
    $this->artisan('up')->assertSuccessful();

    $mockClient->assertNothingSent();
});

it('does nothing when the credentials are missing', function () {
    config()->set('oh-dear.monitor_id', null);
    $mockClient = fakeOhDear();

    $this->artisan('down')->assertSuccessful();
    $this->artisan('up')->assertSuccessful();

    $mockClient->assertNothingSent();
});

it('still puts the application down when Oh Dear fails', function () {
    failingOhDear(500);

    $this->artisan('down')->assertSuccessful();

    expect(app()->isDownForMaintenance())->toBeTrue();
});
