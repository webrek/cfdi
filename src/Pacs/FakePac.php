<?php

namespace Webrek\Cfdi\Pacs;

use Webrek\Cfdi\Contracts\SimulatedPac;
use Webrek\Cfdi\StampResult;

/**
 * A stand-in PAC for local development and tests: returns the sealed XML
 * unchanged with a generated UUID, so application code can exercise the
 * stamping flow without contacting a real provider. It does NOT add a valid
 * Timbre Fiscal Digital — the result is not fiscally valid.
 */
final class FakePac implements SimulatedPac
{
    public function stamp(string $sealedXml): StampResult
    {
        return new StampResult($this->uuid(), $sealedXml, ['driver' => 'fake'], simulated: true);
    }

    private function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0F) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3F) | 0x80);

        return strtoupper(vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4)));
    }
}
