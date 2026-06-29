<?php

namespace Webrek\Cfdi;

use CfdiUtils\CfdiCreator40;
use Webrek\Cfdi\Contracts\Pac;

/**
 * The entry point: start a CFDI 4.0, seal it with a CSD, and stamp it through
 * the configured PAC.
 */
final class Cfdi
{
    public function __construct(
        private readonly Sealer $sealer,
        private readonly Pac $pac,
    ) {}

    /**
     * Start a CFDI 4.0 comprobante. Configure it with the cfdiutils element API
     * (addEmisor, addReceptor, addConcepto, …) before sealing.
     *
     * @param  array<string, string>  $attributes
     */
    public function comprobante(array $attributes = []): CfdiCreator40
    {
        return new CfdiCreator40($attributes);
    }

    public function seal(CfdiCreator40 $creator, Csd $csd): SealedCfdi
    {
        return $this->sealer->seal($creator, $csd);
    }

    public function stamp(SealedCfdi $sealed): StampResult
    {
        return $this->pac->stamp($sealed->xml);
    }

    /**
     * Seal and stamp in one step.
     */
    public function issue(CfdiCreator40 $creator, Csd $csd): StampResult
    {
        return $this->stamp($this->seal($creator, $csd));
    }

    public function pac(): Pac
    {
        return $this->pac;
    }
}
