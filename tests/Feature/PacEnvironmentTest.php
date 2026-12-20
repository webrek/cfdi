<?php

namespace Webrek\Cfdi\Tests\Feature;

use LogicException;
use Webrek\Cfdi\Contracts\Pac;
use Webrek\Cfdi\Contracts\SimulatedPac;
use Webrek\Cfdi\Pacs\FakePac;
use Webrek\Cfdi\StampResult;
use Webrek\Cfdi\Tests\TestCase;

class PacEnvironmentTest extends TestCase
{
    public function test_the_default_fake_is_rejected_in_production_even_with_old_published_config(): void
    {
        $this->app->instance('env', 'production');
        $this->app['config']->set('cfdi', ['pac' => FakePac::class]);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Configure a real CFDI_PAC');
        $this->app->make(Pac::class);
    }

    public function test_staging_requires_explicit_simulation_too(): void
    {
        $this->app->instance('env', 'staging');

        $this->expectException(LogicException::class);
        $this->app->make(Pac::class);
    }

    public function test_simulation_can_be_explicitly_enabled_and_is_marked_in_the_result(): void
    {
        $this->app->instance('env', 'production');
        $this->app['config']->set('cfdi.allow_simulation', true);

        $result = $this->app->make(Pac::class)->stamp('<fixture/>');

        $this->assertTrue($result->simulated);
        $this->assertSame('<fixture/>', $result->xml);
    }

    public function test_a_real_provider_can_be_resolved_without_enabling_simulation(): void
    {
        $this->app->instance('env', 'production');
        $this->app['config']->set('cfdi.pac', ProductionPacFixture::class);

        $this->assertInstanceOf(ProductionPacFixture::class, $this->app->make(Pac::class));
    }

    public function test_custom_simulation_drivers_are_rejected(): void
    {
        $this->app->instance('env', 'production');
        $this->app['config']->set('cfdi.pac', SimulationPacFixture::class);

        $this->expectException(LogicException::class);
        $this->app->make(Pac::class);
    }

    public function test_local_development_keeps_the_fake_available(): void
    {
        $this->app->instance('env', 'local');

        $this->assertInstanceOf(FakePac::class, $this->app->make(Pac::class));
    }

    public function test_existing_result_constructor_remains_compatible(): void
    {
        $result = new StampResult('fixture', '<fixture/>', ['provider' => 'example']);

        $this->assertFalse($result->simulated);
    }

    public function test_invalid_provider_configuration_is_rejected_clearly(): void
    {
        $this->app['config']->set('cfdi.pac', \stdClass::class);

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('must implement');
        $this->app->make(Pac::class);
    }
}

class ProductionPacFixture implements Pac
{
    public function stamp(string $sealedXml): StampResult
    {
        return new StampResult('fixture', $sealedXml);
    }
}

class SimulationPacFixture implements SimulatedPac
{
    public function stamp(string $sealedXml): StampResult
    {
        return new StampResult('fixture', $sealedXml, simulated: true);
    }
}
