<?php

namespace Webrek\Cfdi\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Webrek\Cfdi\SealedCfdi;

class SealedCfdiTest extends TestCase
{
    public function test_it_exposes_and_saves_the_xml(): void
    {
        $sealed = new SealedCfdi('<cfdi:Comprobante Sello="abc"/>');

        $this->assertSame('<cfdi:Comprobante Sello="abc"/>', (string) $sealed);

        $path = tempnam(sys_get_temp_dir(), 'cfdi') ?: '';
        $sealed->save($path);

        $this->assertStringEqualsFile($path, '<cfdi:Comprobante Sello="abc"/>');

        @unlink($path);
    }
}
