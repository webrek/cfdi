# Changelog

Todos los cambios relevantes de `webrek/cfdi` se documentan aquí. El formato
sigue [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), y el proyecto se
adhiere a [Versionado Semántico](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Fixed

- Rechazar PACs de simulación fuera de `local`/`testing` salvo habilitación
  explícita con `CFDI_ALLOW_SIMULATION=true`, incluso con configuración
  publicada anterior. Configurar un PAC real antes de actualizar producción.

### Added

- Contrato `SimulatedPac` y propiedad `StampResult::$simulated` para identificar
  resultados no fiscales sin romper el constructor de proveedores existentes.
- Regresiones de configuración productiva, opt-in de simulación y proveedores
  personalizados.

## [1.0.0] - 2026-06-29

### Added

- Núcleo independiente de framework sobre `eclipxe/cfdiutils` y
  `phpcfdi/credentials`: `Csd` (carga el CSD y firma), `Sealer` (sella un
  CFDI 4.0 — certificado, sumas, cadena de origen y sello), `SealedCfdi`, y el
  orquestador `Cfdi` (`comprobante`, `seal`, `stamp`, `issue`).
- Timbrado detrás de la interfaz `Contracts\Pac`, con `StampResult` y un
  `Pacs\FakePac` para desarrollo y pruebas.
- Puente opcional para Laravel: *service provider*, *facade* `Cfdi`, y
  configuración publicable (CSD, driver de PAC, caché de XSLT). Compatible con
  Laravel 12 y 13 en PHP 8.2+.
- Sellado verificado contra el CSD de pruebas del SAT (`AAA010101AAA`), con los
  XSLT de la cadena de origen incluidos para correr sin red.

[Unreleased]: https://github.com/webrek/cfdi/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/webrek/cfdi/releases/tag/v1.0.0
