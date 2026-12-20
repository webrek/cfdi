<?php

namespace Webrek\Cfdi\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Webrek\Cfdi\Pacs\FakePac;

class FakePacTest extends TestCase
{
    public function test_it_returns_an_uppercase_uuid_and_echoes_the_xml(): void
    {
        $result = (new FakePac)->stamp('<cfdi:Comprobante/>');

        $this->assertMatchesRegularExpression(
            '/^[0-9A-F]{8}-[0-9A-F]{4}-4[0-9A-F]{3}-[89AB][0-9A-F]{3}-[0-9A-F]{12}$/',
            $result->uuid,
        );
        $this->assertSame('<cfdi:Comprobante/>', $result->xml);
        $this->assertSame(['driver' => 'fake'], $result->raw);
        $this->assertTrue($result->simulated);
    }

    public function test_each_stamp_gets_a_distinct_uuid(): void
    {
        $pac = new FakePac;

        $this->assertNotSame($pac->stamp('x')->uuid, $pac->stamp('x')->uuid);
    }
}
