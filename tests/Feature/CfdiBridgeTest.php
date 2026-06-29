<?php

namespace Webrek\Cfdi\Tests\Feature;

use CfdiUtils\CfdiCreator40;
use Webrek\Cfdi\Csd;
use Webrek\Cfdi\Laravel\Facades\Cfdi;
use Webrek\Cfdi\Pacs\FakePac;
use Webrek\Cfdi\Tests\TestCase;

class CfdiBridgeTest extends TestCase
{
    private function creator(): CfdiCreator40
    {
        $creator = Cfdi::comprobante([
            'Serie' => 'A',
            'Folio' => '1',
            'Fecha' => '2024-01-15T12:00:00',
            'FormaPago' => '01',
            'Moneda' => 'MXN',
            'TipoDeComprobante' => 'I',
            'Exportacion' => '01',
            'MetodoPago' => 'PUE',
            'LugarExpedicion' => '06000',
        ]);

        $comprobante = $creator->comprobante();
        $comprobante->addEmisor(['RegimenFiscal' => '601']);
        $comprobante->addReceptor([
            'Rfc' => 'XAXX010101000',
            'Nombre' => 'PUBLICO EN GENERAL',
            'DomicilioFiscalReceptor' => '06000',
            'RegimenFiscalReceptor' => '616',
            'UsoCFDI' => 'S01',
        ]);
        $comprobante->addConcepto([
            'ClaveProdServ' => '01010101',
            'Cantidad' => '1',
            'ClaveUnidad' => 'H87',
            'Descripcion' => 'Producto de prueba',
            'ValorUnitario' => '100.00',
            'Importe' => '100.00',
            'ObjetoImp' => '01',
        ]);

        return $creator;
    }

    public function test_the_default_pac_is_the_fake(): void
    {
        $this->assertInstanceOf(FakePac::class, Cfdi::pac());
    }

    public function test_it_seals_and_stamps_through_the_facade(): void
    {
        $result = Cfdi::issue($this->creator(), $this->app->make(Csd::class));

        $this->assertMatchesRegularExpression('/^[0-9A-F-]{36}$/', $result->uuid);
        $this->assertStringContainsString('Sello="', $result->xml);
        $this->assertStringContainsString('Rfc="AAA010101AAA"', $result->xml);
    }

    public function test_seal_then_stamp_as_separate_steps(): void
    {
        $sealed = Cfdi::seal($this->creator(), $this->app->make(Csd::class));
        $this->assertStringContainsString('Sello="', $sealed->xml);

        $result = Cfdi::stamp($sealed);
        $this->assertSame($sealed->xml, $result->xml);
        $this->assertMatchesRegularExpression('/^[0-9A-F-]{36}$/', $result->uuid);
    }
}
