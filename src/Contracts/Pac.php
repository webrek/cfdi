<?php

namespace Webrek\Cfdi\Contracts;

use Webrek\Cfdi\StampResult;

/**
 * A stamping provider (Proveedor Autorizado de Certificación). Implement this
 * for your PAC (Finkok, SW, etc.); the package ships a fake for testing.
 */
interface Pac
{
    /**
     * Send a sealed CFDI XML for timbrado and return the stamped result.
     */
    public function stamp(string $sealedXml): StampResult;
}
