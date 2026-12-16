<?php

namespace OhDear\StatamicAddon\Console\Commands;

use Illuminate\Console\Command;
use OhDear\StatamicAddon\Exceptions\OhDearUnavailable;
use OhDear\StatamicAddon\OhDear;
use Statamic\Console\RunsInPlease;

class MaintenanceCommand extends Command
{
    use RunsInPlease;

    protected $signature = 'statamic:ohdear:maintenance {state : Use "start" or "stop"}';

    protected $description = 'Start or stop a maintenance period for your Oh Dear monitor';

    public function handle(OhDear $ohDear): int
    {
        $state = $this->argument('state');

        if (! in_array($state, ['start', 'stop'], true)) {
            $this->components->error('Use "start" or "stop", for example: php please ohdear:maintenance start');

            return self::INVALID;
        }

        try {
            $state === 'start'
                ? $ohDear->startMaintenancePeriod()
                : $ohDear->stopMaintenancePeriod();
        } catch (OhDearUnavailable $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->components->info($state === 'start'
            ? 'The maintenance period in Oh Dear has started.'
            : 'The maintenance period in Oh Dear has stopped.');

        return self::SUCCESS;
    }
}
