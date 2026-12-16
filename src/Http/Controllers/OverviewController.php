<?php

namespace OhDear\StatamicAddon\Http\Controllers;

use Illuminate\Contracts\View\View;
use OhDear\StatamicAddon\OhDear;

class OverviewController extends Controller
{
    public function __invoke(OhDear $ohDear): View
    {
        return $this->page('oh-dear::overview', fn () => [
            'monitor' => $ohDear->monitor(),
            'checks' => $ohDear->checks(),
        ]);
    }
}
