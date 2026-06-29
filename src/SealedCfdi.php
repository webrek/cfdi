<?php

namespace Webrek\Cfdi;

use Stringable;

/**
 * A CFDI 4.0 that has been built and sealed (sello), ready to be stamped by a
 * PAC. Not yet fiscally valid — it has no UUID until timbrado.
 */
final class SealedCfdi implements Stringable
{
    public function __construct(public readonly string $xml) {}

    public function save(string $path): void
    {
        file_put_contents($path, $this->xml);
    }

    public function __toString(): string
    {
        return $this->xml;
    }
}
