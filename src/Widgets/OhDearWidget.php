<?php

namespace OhDear\StatamicAddon\Widgets;

use Illuminate\Contracts\Auth\Access\Authorizable;
use Illuminate\Contracts\View\View;
use OhDear\StatamicAddon\Exceptions\OhDearUnavailable;
use OhDear\StatamicAddon\OhDear;
use Statamic\Facades\User;
use Statamic\Widgets\Widget;

class OhDearWidget extends Widget
{
    /** @var string */
    protected static $handle = 'oh_dear';

    public function __construct(
        protected OhDear $ohDear,
    ) {}

    public function html(): View|string
    {
        $user = User::current();

        if (! $user instanceof Authorizable) {
            return '';
        }

        if (! $user->can('show ohdear')) {
            return '';
        }

        try {
            return view('oh-dear::widget', ['checks' => $this->ohDear->checks()]);
        } catch (OhDearUnavailable $exception) {
            if ($exception->getPrevious()) {
                report($exception);
            }

            return view('oh-dear::widget', ['error' => $exception->getMessage()]);
        }
    }
}
