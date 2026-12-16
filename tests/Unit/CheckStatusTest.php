<?php

use OhDear\StatamicAddon\CheckStatus;
use OhDear\StatamicAddon\Tests\Fixtures\OhDearApi;

it('maps each check result to a badge color', function (?string $result, bool $enabled, string $color) {
    $check = CheckStatus::fromApi(OhDearApi::check('uptime', $result, $enabled));

    expect($check->color())->toBe($color);
})->with([
    'succeeded' => ['succeeded', true, 'green'],
    'warning' => ['warning', true, 'amber'],
    'failed' => ['failed', true, 'red'],
    'errored' => ['errored-or-timed-out', true, 'red'],
    'pending' => ['pending', true, 'default'],
    'unknown result' => ['something-new', true, 'default'],
    'disabled' => ['failed', false, 'default'],
]);

it('only counts a check as run when it is enabled and has a finished run', function (bool $enabled, ?string $endedAt, bool $hasRun) {
    $check = CheckStatus::fromApi(OhDearApi::check('uptime', 'succeeded', $enabled, $endedAt));

    expect($check->hasRun())->toBe($hasRun);
})->with([
    'finished run' => [true, '2026-12-16 09:55:00', true],
    'no run yet' => [true, null, false],
    'disabled' => [false, '2026-12-16 09:55:00', false],
]);
