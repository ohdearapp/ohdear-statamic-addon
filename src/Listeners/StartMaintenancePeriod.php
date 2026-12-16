<?php

namespace OhDear\StatamicAddon\Listeners;

use Illuminate\Foundation\Events\MaintenanceModeEnabled;
use OhDear\StatamicAddon\Exceptions\OhDearUnavailable;
use OhDear\StatamicAddon\OhDear;

class StartMaintenancePeriod
{
    public function __construct(
        protected OhDear $ohDear,
    ) {}

    public function handle(MaintenanceModeEnabled $event): void
    {
        if (! config('oh-dear.auto_maintenance')) {
            return;
        }

        if (! $this->ohDear->isConfigured()) {
            return;
        }

        try {
            $this->ohDear->startMaintenancePeriod();
        } catch (OhDearUnavailable $exception) {
            // `php artisan down` must still succeed when Oh Dear cannot be reached.
            report($exception);
        }
    }
}
