<?php

namespace OhDear\StatamicAddon\Http\Controllers;

use Illuminate\Contracts\View\View;
use OhDear\StatamicAddon\OhDear;

class MixedContentController extends Controller
{
    public function __invoke(OhDear $ohDear): View
    {
        return $this->page('oh-dear::mixed-content', function () use ($ohDear) {
            $check = $ohDear->check('mixed_content');

            return [
                'monitor' => $ohDear->monitor(),
                'check' => $check,
                'reportUrl' => $ohDear->reportUrl('mixed_content'),
                'mixedContent' => $check->hasRun() ? $ohDear->mixedContent() : collect(),
            ];
        });
    }
}
