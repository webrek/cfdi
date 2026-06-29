<?php

use Webrek\Cfdi\Pacs\FakePac;

return [

    /*
    |--------------------------------------------------------------------------
    | Certificado de Sello Digital (CSD)
    |--------------------------------------------------------------------------
    |
    | Paths to the SAT-issued .cer and .key, and the key's password. Used to
    | seal CFDIs. Keep these out of version control.
    |
    */

    'csd' => [
        'cer' => env('CFDI_CSD_CER'),
        'key' => env('CFDI_CSD_KEY'),
        'password' => env('CFDI_CSD_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | PAC (timbrado)
    |--------------------------------------------------------------------------
    |
    | The class that stamps a sealed CFDI. It must implement
    | Webrek\Cfdi\Contracts\Pac. The default is a fake for local development;
    | point it at your provider's driver in production.
    |
    */

    'pac' => env('CFDI_PAC', FakePac::class),

    /*
    |--------------------------------------------------------------------------
    | Cadena de origen XSLT cache
    |--------------------------------------------------------------------------
    |
    | Directory where the SAT XSLT files (used to build the cadena de origen)
    | are cached. Leave null to use the system temp directory. Point it at a
    | writable, persistent path in production so it isn't re-downloaded.
    |
    */

    'xslt_cache' => env('CFDI_XSLT_CACHE'),

];
