<?php

namespace Webrek\Cfdi\Tests\Unit;

use CfdiUtils\Cfdi;
use CfdiUtils\CfdiCreator40;
use CfdiUtils\XmlResolver\XmlResolver;
use PHPUnit\Framework\TestCase;
use Webrek\Cfdi\Csd;
use Webrek\Cfdi\Sealer;

class SealerTest extends TestCase
{
    private function sealer(): Sealer
    {
        // Use the bundled SAT XSLT so the cadena de origen builds offline.
        return new Sealer(new XmlResolver(__DIR__ . '/../fixtures/xslt'));
    }

    private function csd(): Csd
    {
        return Csd::fromFiles(
            __DIR__ . '/../fixtures/csd.cer',
            __DIR__ . '/../fixtures/csd.key',
            '12345678a',
        );
    }

    private function creator(): CfdiCreator40
    {
        $creator = new CfdiCreator40([
            'Serie' => 'A',
            'Folio' => '123',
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

    public function test_it_seals_a_cfdi_40_with_a_real_test_csd(): void
    {
        $sealed = $this->sealer()->seal($this->creator(), $this->csd());

        $document = $sealed->xml;

        $this->assertStringContainsString('cfdi:Comprobante', $document);
        $this->assertMatchesRegularExpression('/Sello="[^"]{300,}"/', $document, 'expected a non-empty RSA sello');
        $this->assertStringContainsString('NoCertificado="', $document);
        $this->assertStringContainsString('Certificado="', $document);
        $this->assertStringContainsString('Rfc="AAA010101AAA"', $document);   // emisor from the CSD
        $this->assertStringContainsString('SubTotal="100.00"', $document);
        $this->assertStringContainsString('Total="100.00"', $document);
        $this->assertStringContainsString('schemaLocation', $document);   // SAT definitions moved onto the comprobante

        // The sealed XML re-parses as a valid CFDI document.
        $reparsed = Cfdi::newFromString($document);
        $this->assertNotSame('', (string) $reparsed->getNode()['Sello']);
    }
}
