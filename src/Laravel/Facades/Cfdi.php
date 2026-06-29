<?php

namespace Webrek\Cfdi\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \CfdiUtils\CfdiCreator40 comprobante(array<string, string> $attributes = [])
 * @method static \Webrek\Cfdi\SealedCfdi seal(\CfdiUtils\CfdiCreator40 $creator, \Webrek\Cfdi\Csd $csd)
 * @method static \Webrek\Cfdi\StampResult stamp(\Webrek\Cfdi\SealedCfdi $sealed)
 * @method static \Webrek\Cfdi\StampResult issue(\CfdiUtils\CfdiCreator40 $creator, \Webrek\Cfdi\Csd $csd)
 * @method static \Webrek\Cfdi\Contracts\Pac pac()
 *
 * @see \Webrek\Cfdi\Cfdi
 */
class Cfdi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'cfdi';
    }
}
