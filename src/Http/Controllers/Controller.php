<?php

namespace OhDear\StatamicAddon\Http\Controllers;

use Closure;
use Illuminate\Contracts\View\View;
use OhDear\StatamicAddon\Exceptions\OhDearUnavailable;
use Statamic\Http\Controllers\CP\CpController;

abstract class Controller extends CpController
{
    /**
     * Renders the view with the data from Oh Dear, or an error page when Oh Dear cannot be reached.
     *
     * @param  Closure(): array<string, mixed>  $data
     */
    protected function page(string $view, Closure $data): View
    {
        $this->authorize('show ohdear');

        try {
            return view($view, $data());
        } catch (OhDearUnavailable $exception) {
            if ($exception->getPrevious()) {
                report($exception);
            }

            return view('oh-dear::error', ['message' => $exception->getMessage()]);
        }
    }
}
