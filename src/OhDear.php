<?php

namespace OhDear\StatamicAddon;

use Closure;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use JsonException;
use OhDear\PhpSdk\Dto\BrokenLink;
use OhDear\PhpSdk\Dto\CertificateHealth;
use OhDear\PhpSdk\Dto\DowntimePeriod;
use OhDear\PhpSdk\Dto\MixedContent;
use OhDear\PhpSdk\Dto\Monitor;
use OhDear\PhpSdk\Dto\Uptime;
use OhDear\PhpSdk\Enums\UptimeSplit;
use OhDear\PhpSdk\Exceptions\OhDearException;
use OhDear\PhpSdk\OhDear as OhDearSdk;
use OhDear\StatamicAddon\Exceptions\OhDearUnavailable;
use Saloon\Exceptions\SaloonException;

class OhDear
{
    public const CHECK_TYPES = [
        'uptime',
        'broken_links',
        'mixed_content',
        'certificate_health',
    ];

    protected ?Monitor $monitor = null;

    public function __construct(
        protected Container $container,
    ) {}

    public function isConfigured(): bool
    {
        if (blank(config('oh-dear.api_key'))) {
            return false;
        }

        return $this->monitorId() !== null;
    }

    public function monitorId(): ?int
    {
        $monitorId = filter_var(config('oh-dear.monitor_id'), FILTER_VALIDATE_INT);

        if ($monitorId === false) {
            return null;
        }

        return $monitorId;
    }

    public function monitor(): Monitor
    {
        return $this->monitor ??= $this->request(
            fn (OhDearSdk $sdk, int $monitorId) => $sdk->monitor($monitorId)
        );
    }

    /** @return Collection<string, CheckStatus> */
    public function checks(): Collection
    {
        $checks = collect($this->monitor()->checks)->keyBy('type');

        return collect(self::CHECK_TYPES)
            ->mapWithKeys(fn (string $type) => [
                $type => $checks->has($type)
                    ? CheckStatus::fromApi($checks->get($type))
                    : CheckStatus::notEnabled($type),
            ]);
    }

    public function check(string $type): CheckStatus
    {
        return $this->checks()->get($type) ?? CheckStatus::notEnabled($type);
    }

    /** @return Collection<int, Uptime> */
    public function uptime(Carbon $from, Carbon $to, UptimeSplit $split): Collection
    {
        return collect($this->request(fn (OhDearSdk $sdk, int $monitorId) => $sdk->uptime(
            $monitorId,
            $from->format('Y-m-d H:i:s'),
            $to->format('Y-m-d H:i:s'),
            $split,
        )));
    }

    /** @return Collection<int, DowntimePeriod> */
    public function downtime(Carbon $from, Carbon $to): Collection
    {
        return collect($this->request(fn (OhDearSdk $sdk, int $monitorId) => $sdk->downtime(
            $monitorId,
            $from->format('Y-m-d H:i:s'),
            $to->format('Y-m-d H:i:s'),
        )));
    }

    /** @return Collection<int, BrokenLink> */
    public function brokenLinks(): Collection
    {
        return $this->request(
            fn (OhDearSdk $sdk, int $monitorId) => collect(iterator_to_array($sdk->brokenLinks($monitorId), false))
        );
    }

    /** @return Collection<int, MixedContent> */
    public function mixedContent(): Collection
    {
        return collect($this->request(
            fn (OhDearSdk $sdk, int $monitorId) => $sdk->mixedContent($monitorId)
        ));
    }

    public function certificateHealth(): CertificateHealth
    {
        return $this->request(
            fn (OhDearSdk $sdk, int $monitorId) => $sdk->certificateHealth($monitorId)
        );
    }

    public function startMaintenancePeriod(): void
    {
        $this->request(fn (OhDearSdk $sdk, int $monitorId) => $sdk->startMaintenancePeriod($monitorId));
    }

    public function stopMaintenancePeriod(): void
    {
        $this->request(fn (OhDearSdk $sdk, int $monitorId) => $sdk->stopMaintenancePeriod($monitorId));
    }

    public function reportUrl(string $type): string
    {
        $path = str_replace('_', '-', $type);

        return "https://ohdear.app/monitors/{$this->monitorId()}/check/{$path}/report";
    }

    /**
     * @template TReturn
     *
     * @param  Closure(OhDearSdk, int): TReturn  $callback
     * @return TReturn
     */
    protected function request(Closure $callback): mixed
    {
        $monitorId = $this->monitorId();

        if ($monitorId === null) {
            throw OhDearUnavailable::missingCredentials();
        }

        if (blank(config('oh-dear.api_key'))) {
            throw OhDearUnavailable::missingCredentials();
        }

        try {
            return $callback($this->container->make(OhDearSdk::class), $monitorId);
        } catch (OhDearException|SaloonException|JsonException $exception) {
            throw OhDearUnavailable::fromException($exception);
        }
    }
}
