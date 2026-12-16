<?php

namespace OhDear\StatamicAddon\Tests;

use OhDear\StatamicAddon\ServiceProvider;
use Saloon\Config;
use Saloon\Http\Faking\MockClient;
use Statamic\Testing\AddonTestCase;
use Statamic\Testing\Concerns\PreventsSavingStacheItemsToDisk;

abstract class TestCase extends AddonTestCase
{
    use PreventsSavingStacheItemsToDisk;

    protected string $addonServiceProvider = ServiceProvider::class;

    protected function setUp(): void
    {
        parent::setUp();

        Config::preventStrayRequests();
    }

    protected function tearDown(): void
    {
        MockClient::destroyGlobal();

        if ($this->app->isDownForMaintenance()) {
            $this->app->maintenanceMode()->deactivate();
        }

        parent::tearDown();
    }

    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('oh-dear.api_key', 'test-token');
        $app['config']->set('oh-dear.monitor_id', '1234');
        $app['config']->set('statamic.users.repositories.file.paths.roles', __DIR__.'/__fixtures__/dev-null/roles.yaml');
        $app['config']->set('statamic.users.repositories.file.paths.groups', __DIR__.'/__fixtures__/dev-null/groups.yaml');
    }
}
