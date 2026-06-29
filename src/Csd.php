<?php

namespace Webrek\Cfdi;

use CfdiUtils\Certificado\Certificado;
use PhpCfdi\Credentials\Credential;

/**
 * A Certificado de Sello Digital (CSD): the SAT-issued certificate and private
 * key an issuer uses to seal a CFDI. Wraps phpcfdi/credentials for the key
 * handling and exposes the cfdiutils Certificado for building.
 */
final class Csd
{
    private function __construct(
        private readonly Credential $credential,
        private readonly string $cerFile,
    ) {}

    /**
     * Open a CSD from the SAT-issued `.cer` and `.key` files.
     */
    public static function fromFiles(string $cerFile, string $keyFile, string $password): self
    {
        return new self(Credential::openFiles($cerFile, $keyFile, $password), $cerFile);
    }

    public function rfc(): string
    {
        return $this->credential->rfc();
    }

    public function legalName(): string
    {
        return $this->credential->legalName();
    }

    public function serialNumber(): string
    {
        return $this->credential->certificate()->serialNumber()->bytes();
    }

    /**
     * True when this credential is a CSD (sello), not a FIEL/e.firma.
     */
    public function isCsd(): bool
    {
        return $this->credential->isCsd();
    }

    public function credential(): Credential
    {
        return $this->credential;
    }

    /**
     * The cfdiutils certificate, used to stamp the Certificado / NoCertificado
     * onto the comprobante.
     */
    public function certificado(): Certificado
    {
        return new Certificado($this->cerFile);
    }

    /**
     * Sign the cadena de origen and return the base64 sello.
     */
    public function sign(string $cadenaDeOrigen): string
    {
        return base64_encode($this->credential->privateKey()->sign($cadenaDeOrigen, OPENSSL_ALGO_SHA256));
    }
}
