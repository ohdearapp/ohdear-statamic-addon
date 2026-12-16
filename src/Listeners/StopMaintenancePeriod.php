<?php

namespace OhDear\StatamicAddon\Listeners;

use Illuminate\Foundation\Events\MaintenanceModeDisabled;
use OhDear\StatamicAddon\Exceptions\OhDearUnavailable;
use OhDear\StatamicAddon\OhDear;

class StopMaintenancePeriod
{
    public function __construct(
        protected OhDear $ohDear,
    ) {}

    public function handle(MaintenanceModeDisabled $event): void
    {
        if (! config('oh-dear.auto_maintenance')) {
            return;
        }

        if (! $this->ohDear->isConfigured()) {
            return;
        }

        try {
            $this->ohDear->stopMaintenancePeriod();
        } catch (OhDearUnavailable $exception) {
            // `php artisan up` must still succeed when Oh Dear cannot be reached.
            report($exception);
        }
    }
}
