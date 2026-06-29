<?php

namespace Webrek\Cfdi;

use CfdiUtils\CfdiCreator40;
use CfdiUtils\XmlResolver\XmlResolver;

/**
 * Seals a CFDI 4.0: stamps the certificate, totals the conceptos, builds the
 * cadena de origen (via the SAT XSLT) and signs it with the CSD to produce the
 * Sello. The XML it returns is valid to send to a PAC for timbrado.
 */
final class Sealer
{
    public function __construct(private readonly ?XmlResolver $xmlResolver = null) {}

    public function seal(CfdiCreator40 $creator, Csd $csd): SealedCfdi
    {
        if ($this->xmlResolver !== null) {
            $creator->setXmlResolver($this->xmlResolver);
        }

        $creator->putCertificado($csd->certificado());
        $creator->addSumasConceptos();

        $creator->comprobante()['Sello'] = $csd->sign($creator->buildCadenaDeOrigen());

        $creator->moveSatDefinitionsToComprobante();

        return new SealedCfdi($creator->asXml());
    }
}
