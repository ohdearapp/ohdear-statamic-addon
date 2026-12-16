<?php

namespace OhDear\StatamicAddon\Support;

use Illuminate\Support\Carbon;
use Statamic\Statamic;

class Dates
{
    /**
     * Formats a UTC date from the Oh Dear API in the control panel's timezone and date format.
     */
    public static function dateTime(?string $utcDate): ?string
    {
        if ($utcDate === null) {
            return null;
        }

        return Carbon::parse($utcDate, 'UTC')
            ->setTimezone(Statamic::displayTimezone())
            ->format(Statamic::dateTimeFormat());
    }
}
