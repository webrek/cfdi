<?php

namespace Webrek\Cfdi;

/**
 * The outcome of a timbrado: the fiscal UUID (folio fiscal) and the stamped
 * XML returned by the PAC.
 */
final class StampResult
{
    /**
     * @param  array<string, mixed>  $raw  the PAC's raw response, for auditing
     */
    public function __construct(
        public readonly string $uuid,
        public readonly string $xml,
        public readonly array $raw = [],
    ) {}
}
