<?php

namespace OhDear\StatamicAddon;

use Illuminate\Foundation\Events\MaintenanceModeDisabled;
use Illuminate\Foundation\Events\MaintenanceModeEnabled;
use OhDear\PhpSdk\OhDear as OhDearSdk;
use OhDear\StatamicAddon\Console\Commands\MaintenanceCommand;
use OhDear\StatamicAddon\Listeners\StartMaintenancePeriod;
use OhDear\StatamicAddon\Listeners\StopMaintenancePeriod;
use OhDear\StatamicAddon\Widgets\OhDearWidget;
use Statamic\CP\Navigation\Nav as Navigation;
use Statamic\Facades\CP\Nav;
use Statamic\Facades\Permission;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $viewNamespace = 'oh-dear';

    protected $routes = [
        'cp' => __DIR__.'/../routes/cp.php',
    ];

    protected $widgets = [
        OhDearWidget::class,
    ];

    protected $commands = [
        MaintenanceCommand::class,
    ];

    protected $listen = [
        MaintenanceModeEnabled::class => [StartMaintenancePeriod::class],
        MaintenanceModeDisabled::class => [StopMaintenancePeriod::class],
    ];

    public function register(): void
    {
        $this->app->bind(OhDearSdk::class, fn () => new OhDearSdk((string) config('oh-dear.api_key')));

        $this->app->scoped(OhDear::class);
    }

    public function bootAddon(): void
    {
        Nav::extend(function (Navigation $nav) {
            $nav->create('Oh Dear')
                ->section('Tools')
                ->icon('chart-monitoring-indicator')
                ->route('oh-dear.index')
                ->can('show ohdear')
                ->children([
                    $nav->item(__('oh-dear::lang.uptime'))->route('oh-dear.uptime'),
                    $nav->item(__('oh-dear::lang.broken_links'))->route('oh-dear.broken-links'),
                    $nav->item(__('oh-dear::lang.mixed_content'))->route('oh-dear.mixed-content'),
                    $nav->item(__('oh-dear::lang.certificate_health'))->route('oh-dear.certificate-health'),
                ]);
        });

        Permission::extend(function () {
            Permission::group('ohdear', 'Oh Dear', function () {
                Permission::register('show ohdear')->label(__('oh-dear::lang.permission_show'));
            });
        });
    }
}
