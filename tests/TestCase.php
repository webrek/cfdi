<?php

namespace Webrek\Cfdi\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Webrek\Cfdi\Laravel\CfdiServiceProvider;

/**
 * Base for the Laravel-bridge tests. The pure-core tests under tests/Unit
 * extend PHPUnit's TestCase directly.
 */
abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [CfdiServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('cfdi.csd.cer', __DIR__ . '/fixtures/csd.cer');
        $app['config']->set('cfdi.csd.key', __DIR__ . '/fixtures/csd.key');
        $app['config']->set('cfdi.csd.password', '12345678a');
        $app['config']->set('cfdi.xslt_cache', __DIR__ . '/fixtures/xslt');
    }
}
