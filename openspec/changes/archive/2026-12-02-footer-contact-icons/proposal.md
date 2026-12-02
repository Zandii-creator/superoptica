# Proposal

## Why

El bloque «Contacto» del footer presenta cinco canales como texto plano: WhatsApp, teléfono, Telegram, Instagram y Facebook. Sin una señal visual, el visitante debe leer cada línea para distinguir el canal, y en un móvil modesto la columna se percibe como una lista uniforme sin jerarquía. Un ícono por canal acelera el reconocimiento sin agregar peso ni JavaScript, alineado con la paleta blanco/azul y con el rendimiento exigido por el proyecto.

## What Changes

- Cada enlace del bloque «Contacto» del footer muestra un ícono SVG inline antes del texto, con el glifo propio de su canal.
- Los íconos heredan el color del enlace (`currentColor`): WhatsApp conserva el azul de marca y el resto permanece en el gris azulado actual.
- Se agrega un componente Blade reutilizable con el mapa de glifos y un glifo genérico de enlace como respaldo.
- `SiteSettings::socialLinks()` identifica cada red con una clave de ícono, de modo que una red nueva no quede sin glifo ni rompa el render.
- Los íconos son decorativos (`aria-hidden`), el texto accesible de cada enlace no cambia y no se introduce ninguna dependencia nueva.
- El alcance se limita al footer: otras vistas que muestran canales de contacto quedan intactas.

## Capabilities

### New Capabilities

- Ninguna.

### Modified Capabilities

- `store-contact`: el requisito «Canales de contacto» incorpora la identificación visual de cada canal mediante un ícono propio, decorativo y sin alterar la accesibilidad ni los enlaces accionables.

## Impact

- `resources/views/components/layout.blade.php` (bloque «Contacto» del footer).
- Nuevo `resources/views/components/contact-icon.blade.php`.
- `app/Models/SiteSettings.php` (`socialLinks()`).
- Pruebas de `tests/Feature/PageFrameTest.php` y `tests/Feature/SiteSettingsTest.php`.
- Sin dependencias nuevas, sin cambios de base de datos, sin cambios en el panel de administración y sin afectar el peso de la carga inicial.
