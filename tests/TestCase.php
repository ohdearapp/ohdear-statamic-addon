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

        parent::tearDown();
    }

    protected function getEnvironmentSetUp($app)
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('oh-dear.api_key', 'test-token');
        $app['config']->set('oh-dear.monitor_id', '1234');
    }
}
