# Proposal

## Why

El aviso de privacidad se almacena y muestra hoy como texto plano en el pie de página, lo que limita su formato y dificulta presentar un texto legal completo. Se necesita que el administrador pueda redactarlo con formato (Markdown) y que el sitio lo muestre renderizado, además de ofrecer una página dedicada para consultarlo completo.

## What Changes

- El campo `privacy_notice` de Ajustes del sitio pasa de texto plano a Markdown y se edita con el editor Markdown de Filament.
- El sitio renderiza el aviso como HTML saneado, en la nueva página dedicada.
- Se añade la ruta pública `/privacidad` con su controlador y vista para mostrar el aviso completo.
- El pie de página muestra únicamente un enlace a la página dedicada del aviso cuando está configurado.

## Capabilities

### New Capabilities

<!-- none -->

### Modified Capabilities

- `site-settings`: el aviso de privacidad se redacta en Markdown, se renderiza como HTML saneado y se consulta también en una página dedicada.

## Impact

- Código afectado: `app/Models/SiteSettings.php`, `app/Filament/Pages/ManageSiteSettings.php`, `resources/views/components/layout.blade.php`, nueva ruta y controlador/vista de privacidad, y `resources/views/sitemap.blade.php` si se incluye la página.
- Sin cambios de base de datos: `privacy_notice` ya es texto.
- Dependencias: se usa `Str::markdown()` y `Str::sanitizeHtml()` disponibles en el stack actual.