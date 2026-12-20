<?php

namespace Webrek\Cfdi;

/**
 * The outcome returned by a PAC. A simulated result is not a fiscal timbre.
 * A non-simulated result still depends on the configured provider's contract;
 * this value object does not independently certify fiscal validity.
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
        public readonly bool $simulated = false,
    ) {}
}
