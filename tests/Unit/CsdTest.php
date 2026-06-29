<?php

namespace Webrek\Cfdi\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Webrek\Cfdi\Csd;

class CsdTest extends TestCase
{
    private function csd(): Csd
    {
        return Csd::fromFiles(
            __DIR__ . '/../fixtures/csd.cer',
            __DIR__ . '/../fixtures/csd.key',
            '12345678a',
        );
    }

    public function test_it_loads_the_csd_metadata(): void
    {
        $csd = $this->csd();

        $this->assertSame('AAA010101AAA', $csd->rfc());
        $this->assertNotSame('', $csd->serialNumber());
        $this->assertNotSame('', $csd->legalName());
    }

    public function test_it_exposes_the_cfdiutils_certificado(): void
    {
        $this->assertSame('AAA010101AAA', $this->csd()->certificado()->getRfc());
    }

    public function test_it_signs_data_verifiably(): void
    {
        $csd = $this->csd();

        $sello = $csd->sign('cadena de origen de prueba');

        $signature = base64_decode($sello);
        $publicKey = $csd->credential()->certificate()->publicKey();

        $this->assertTrue($publicKey->verify('cadena de origen de prueba', $signature, OPENSSL_ALGO_SHA256));
        $this->assertFalse($publicKey->verify('otra cadena', $signature, OPENSSL_ALGO_SHA256));
    }
}
