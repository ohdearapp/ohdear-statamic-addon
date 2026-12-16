<?php

namespace OhDear\StatamicAddon\Http\Controllers;

use Illuminate\Contracts\View\View;
use OhDear\PhpSdk\Enums\UptimeSplit;
use OhDear\StatamicAddon\OhDear;

class UptimeController extends Controller
{
    public function __invoke(OhDear $ohDear): View
    {
        return $this->page('oh-dear::uptime', fn () => [
            'monitor' => $ohDear->monitor(),
            'check' => $ohDear->check('uptime'),
            'reportUrl' => $ohDear->reportUrl('uptime'),
            'pastDays' => $ohDear->uptime(now()->subDays(6)->startOfDay(), now(), UptimeSplit::Day)->reverse(),
            'pastMonths' => $ohDear->uptime(now()->subMonths(11)->startOfMonth(), now(), UptimeSplit::Month)->reverse(),
            'downtimes' => $ohDear->downtime(now()->subMonths(6), now()),
        ]);
    }
}
