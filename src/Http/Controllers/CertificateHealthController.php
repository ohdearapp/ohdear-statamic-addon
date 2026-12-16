<?php

namespace OhDear\StatamicAddon\Http\Controllers;

use Illuminate\Contracts\View\View;
use OhDear\StatamicAddon\OhDear;

class CertificateHealthController extends Controller
{
    public function __invoke(OhDear $ohDear): View
    {
        return $this->page('oh-dear::certificate-health', function () use ($ohDear) {
            $check = $ohDear->check('certificate_health');

            return [
                'monitor' => $ohDear->monitor(),
                'check' => $check,
                'reportUrl' => $ohDear->reportUrl('certificate_health'),
                'certificate' => $check->hasRun() ? $ohDear->certificateHealth() : null,
            ];
        });
    }
}
