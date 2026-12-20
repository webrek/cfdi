<?php

namespace Webrek\Cfdi\Laravel;

use CfdiUtils\XmlResolver\XmlResolver;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use LogicException;
use Webrek\Cfdi\Cfdi;
use Webrek\Cfdi\Contracts\Pac;
use Webrek\Cfdi\Contracts\SimulatedPac;
use Webrek\Cfdi\Csd;
use Webrek\Cfdi\Pacs\FakePac;
use Webrek\Cfdi\Sealer;

class CfdiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/cfdi.php', 'cfdi');

        $this->app->singleton(Sealer::class, function (Application $app): Sealer {
            $cache = $app['config']->get('cfdi.xslt_cache');

            return new Sealer(is_string($cache) && $cache !== '' ? new XmlResolver($cache) : null);
        });

        $this->app->bind(Pac::class, function (Application $app): Pac {
            $pac = $app->make((string) $app['config']->get('cfdi.pac', FakePac::class));

            if (! $pac instanceof Pac) {
                throw new LogicException('CFDI_PAC must implement Webrek\\Cfdi\\Contracts\\Pac.');
            }

            if ($pac instanceof SimulatedPac
                && ! $app->environment(['local', 'testing'])
                && $app['config']->get('cfdi.allow_simulation', false) !== true) {
                throw new LogicException('Configure a real CFDI_PAC outside local/testing, or explicitly enable CFDI_ALLOW_SIMULATION for non-fiscal testing.');
            }

            return $pac;
        });

        $this->app->singleton(Csd::class, function (Application $app): Csd {
            $csd = (array) $app['config']->get('cfdi.csd');

            return Csd::fromFiles((string) ($csd['cer'] ?? ''), (string) ($csd['key'] ?? ''), (string) ($csd['password'] ?? ''));
        });

        $this->app->singleton('cfdi', fn (Application $app): Cfdi => new Cfdi(
            $app->make(Sealer::class),
            $app->make(Pac::class),
        ));
        $this->app->alias('cfdi', Cfdi::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/cfdi.php' => $this->app->configPath('cfdi.php'),
            ], 'cfdi-config');
        }
    }
}
