<?php

namespace OhDear\StatamicAddon\Exceptions;

use OhDear\PhpSdk\Exceptions\OhDearException;
use RuntimeException;
use Throwable;

class OhDearUnavailable extends RuntimeException
{
    public static function missingCredentials(): self
    {
        return new self(__('oh-dear::lang.error_missing_credentials'));
    }

    public static function fromException(Throwable $exception): self
    {
        $status = $exception instanceof OhDearException
            ? $exception->response->status()
            : null;

        $message = match ($status) {
            401, 403 => __('oh-dear::lang.error_unauthorized'),
            404 => __('oh-dear::lang.error_monitor_not_found'),
            422 => __('oh-dear::lang.error_no_report'),
            default => __('oh-dear::lang.error_unreachable'),
        };

        return new self($message, previous: $exception);
    }
}
