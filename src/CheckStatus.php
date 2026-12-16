<?php

namespace OhDear\StatamicAddon;

use Illuminate\Support\Carbon;
use OhDear\PhpSdk\Enums\CheckResult;

class CheckStatus
{
    public function __construct(
        public readonly string $type,
        public readonly bool $enabled,
        public readonly ?CheckResult $result = null,
        public readonly ?Carbon $lastRunAt = null,
    ) {}

    /** @param array<string, mixed> $check */
    public static function fromApi(array $check): self
    {
        $lastRunAt = $check['latest_run_ended_at'] ?? null;

        return new self(
            type: $check['type'],
            enabled: (bool) ($check['enabled'] ?? false),
            result: CheckResult::tryFrom((string) ($check['latest_run_result'] ?? '')),
            lastRunAt: $lastRunAt ? Carbon::parse($lastRunAt, 'UTC') : null,
        );
    }

    public static function notEnabled(string $type): self
    {
        return new self(type: $type, enabled: false);
    }

    public function hasRun(): bool
    {
        if (! $this->enabled) {
            return false;
        }

        return $this->lastRunAt !== null;
    }

    public function label(): string
    {
        if (! $this->enabled) {
            return __('oh-dear::lang.not_enabled');
        }

        return match ($this->result) {
            CheckResult::Succeeded => __("oh-dear::lang.status.{$this->type}.succeeded"),
            CheckResult::Failed => __("oh-dear::lang.status.{$this->type}.failed"),
            CheckResult::Warning => __('oh-dear::lang.warning'),
            CheckResult::ErroredOrTimedOut => __('oh-dear::lang.errored'),
            default => __('oh-dear::lang.pending'),
        };
    }

    /**
     * Returns one of the colors that Statamic's badge component supports.
     */
    public function color(): string
    {
        if (! $this->enabled) {
            return 'default';
        }

        return match ($this->result) {
            CheckResult::Succeeded => 'green',
            CheckResult::Warning => 'amber',
            CheckResult::Failed, CheckResult::ErroredOrTimedOut => 'red',
            default => 'default',
        };
    }

    /**
     * Returns one of the variants that Statamic's alert component supports.
     */
    public function alertVariant(): string
    {
        return match ($this->color()) {
            'green' => 'success',
            'amber' => 'warning',
            'red' => 'error',
            default => 'default',
        };
    }

    public function lastChecked(): ?string
    {
        if ($this->lastRunAt === null) {
            return null;
        }

        return __('oh-dear::lang.last_checked', ['time' => $this->lastRunAt->diffForHumans()]);
    }
}
