# CFDI

[![Última versión](https://img.shields.io/github/v/tag/webrek/cfdi?sort=semver&label=versión&style=flat-square)](https://github.com/webrek/cfdi/releases)
[![Tests](https://img.shields.io/github/actions/workflow/status/webrek/cfdi/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/webrek/cfdi/actions/workflows/tests.yml)
[![PHP](https://img.shields.io/badge/php-%5E8.2-777bb4?style=flat-square)](https://php.net)
[![Licencia](https://img.shields.io/github/license/webrek/cfdi?style=flat-square)](LICENSE)

Construye y **sella** CFDI 4.0 sobre el ecosistema
[phpcfdi/eclipxe](https://github.com/phpcfdi), y **timbra** detrás de un driver
de PAC intercambiable.

Un **núcleo independiente de framework** con un **puente opcional para Laravel**
(configuración, *facade*).

```php
use Webrek\Cfdi\Laravel\Facades\Cfdi;
use Webrek\Cfdi\Csd;

$creator = Cfdi::comprobante([
    'Serie' => 'A', 'Folio' => '1001', 'Fecha' => now()->format('Y-m-d\TH:i:s'),
    'FormaPago' => '01', 'Moneda' => 'MXN', 'TipoDeComprobante' => 'I',
    'Exportacion' => '01', 'MetodoPago' => 'PUE', 'LugarExpedicion' => '06000',
]);

$comprobante = $creator->comprobante();
$comprobante->addEmisor(['RegimenFiscal' => '601']);              // RFC/Nombre se toman del CSD al sellar
$comprobante->addReceptor([
    'Rfc' => 'XAXX010101000', 'Nombre' => 'PUBLICO EN GENERAL',
    'DomicilioFiscalReceptor' => '06000', 'RegimenFiscalReceptor' => '616', 'UsoCFDI' => 'S01',
]);
$comprobante->addConcepto([
    'ClaveProdServ' => '01010101', 'Cantidad' => '1', 'ClaveUnidad' => 'H87',
    'Descripcion' => 'Servicio', 'ValorUnitario' => '100.00', 'Importe' => '100.00', 'ObjetoImp' => '01',
]);

$resultado = Cfdi::issue($creator, app(Csd::class));   // sella + timbra
$resultado->uuid;   // folio fiscal
$resultado->xml;    // CFDI timbrado
```

> **Qué hace y qué no.** Arma el CFDI 4.0 y lo **sella** con tu CSD (lo difícil y
> verificable). El **timbrado** lo realiza tu PAC a través de un driver — el
> paquete trae uno *falso* para desarrollo. No valida el comprobante contra el
> SAT ni reemplaza las reglas de negocio de tu facturación. El algoritmo de
> sellado está verificado contra el CSD de pruebas del SAT.

## Instalación

```bash
composer require webrek/cfdi
```

Requiere las extensiones `dom`, `xsl` y `openssl` (para la cadena de origen y el
sellado).

### En Laravel

El *service provider* se descubre solo. Publica la configuración y apunta tu CSD:

```bash
php artisan vendor:publish --tag=cfdi-config
```

```dotenv
CFDI_CSD_CER=/ruta/csd.cer
CFDI_CSD_KEY=/ruta/csd.key
CFDI_CSD_PASSWORD=...
CFDI_PAC=App\Cfdi\MiPac          # obligatorio para timbrado real
CFDI_XSLT_CACHE=/ruta/persistente # caché de los XSLT del SAT
```

### En cualquier otro lado

```php
use Webrek\Cfdi\{Sealer, Csd};

$csd = Csd::fromFiles('csd.cer', 'csd.key', 'contraseña');
$sealed = (new Sealer)->seal($creator, $csd);   // $creator es un CfdiUtils\CfdiCreator40

$resultado = (new MiPac)->stamp($sealed->xml);
```

## El driver de PAC

El timbrado vive detrás de una interfaz para que conectes tu proveedor (Finkok,
SW, etc.):

```php
use Webrek\Cfdi\Contracts\Pac;
use Webrek\Cfdi\StampResult;

final class MiPac implements Pac
{
    public function stamp(string $sealedXml): StampResult
    {
        // …llama al web service de tu PAC con $sealedXml…
        return new StampResult($uuid, $xmlTimbrado, $respuestaCruda);
    }
}
```

`Webrek\Cfdi\Pacs\FakePac` (el default) devuelve el XML sellado con un UUID
generado, para que tus pruebas ejerciten el flujo sin contactar a un PAC real.
Su resultado incluye `$resultado->simulated === true` y **no tiene validez
fiscal**. Fuera de los entornos Laravel `local` y `testing`, el proveedor rechaza
los drivers que implementan `Contracts\SimulatedPac` (incluido `FakePac`).
Configura tu PAC real antes de desplegar. Para una simulación intencional en otro
entorno puedes definir `CFDI_ALLOW_SIMULATION=true`; esa opción no convierte el
resultado simulado en un timbre válido.

Al actualizar, revisa también la configuración que ya publicaste en tu
aplicación y regenera su caché de configuración. La comprobación se ejecuta
aunque tu archivo de configuración antiguo todavía seleccione `FakePac`.
Los drivers de simulación personalizados deben implementar `SimulatedPac` y
devolver `new StampResult(..., simulated: true)`. Los PAC existentes pueden
seguir usando el constructor de tres argumentos. Un valor `simulated=false`
identifica un resultado que el proveedor presenta como real; esta propiedad
no sustituye la validación de negocio del proveedor.

## La cadena de origen (XSLT del SAT)

El sellado construye la cadena de origen con los XSLT del SAT. La primera vez se
descargan y se cachean; configura `CFDI_XSLT_CACHE` a una ruta persistente y
escribible en producción para no volver a bajarlos.

## Pruebas

```bash
composer test
```

La suite del núcleo sella un CFDI 4.0 con el **CSD de pruebas del SAT**
(RFC `AAA010101AAA`) usando los XSLT incluidos en `tests/fixtures`, así que corre
sin red.

## Contribuir

Consulta [CONTRIBUTING.md](CONTRIBUTING.md). Corre `make check` antes de abrir un
*pull request*.

## Seguridad

Reporta vulnerabilidades a través del
[formulario de avisos de seguridad](https://github.com/webrek/cfdi/security/advisories/new),
no como *issues* públicos. Consulta [SECURITY.md](SECURITY.md).

## Licencia

Licencia MIT (MIT). Consulta [LICENSE](LICENSE).
