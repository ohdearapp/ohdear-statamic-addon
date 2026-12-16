<?php

namespace OhDear\StatamicAddon\Http\Controllers;

use Illuminate\Contracts\View\View;
use OhDear\StatamicAddon\OhDear;

class BrokenLinksController extends Controller
{
    public function __invoke(OhDear $ohDear): View
    {
        return $this->page('oh-dear::broken-links', function () use ($ohDear) {
            $check = $ohDear->check('broken_links');

            return [
                'monitor' => $ohDear->monitor(),
                'check' => $check,
                'reportUrl' => $ohDear->reportUrl('broken_links'),
                'brokenLinks' => $check->hasRun() ? $ohDear->brokenLinks() : collect(),
            ];
        });
    }
}
