# Design

## Context

El aviso de privacidad se guarda hoy en la columna de texto `privacy_notice` de `site_settings` y se muestra como texto plano en el pie de página. No hay página dedicada ni soporte de formato. El stack ya incluye Filament 4 (con `MarkdownEditor`) y Laravel/CommonMark, por lo que no se requieren dependencias nuevas ni migraciones.

## Goals / Non-Goals

**Goals:**
- Permitir Markdown en `privacy_notice` y editarlo con el editor Markdown de Filament.
- Renderizar el aviso como HTML saneado en el pie de página y en una página dedicada.
- Añadir la ruta pública `/privacidad` con controlador invocable y vista propia.
- Enlazar la página dedicada desde el pie de página cuando el aviso esté configurado.

**Non-Goals:**
- No se migra la base de datos ni se cambia el tipo de la columna.
- No se implementa versionado, historial ni multiidioma del aviso.
- No se añaden imágenes adjuntas al aviso (el editor puede desactivarlas o usar el disco `public` si se habilitan).

## Decisions

- **Editor:** usar `Filament\Forms\Components\MarkdownEditor` en lugar de `Textarea`, manteniendo el campo opcional. Alternativa descartada: mantener `Textarea` con ayuda de formato; ofrece peor experiencia y no aprovecha el editor ya disponible.
- **Renderizado:** usar `str($settings->privacy_notice)->markdown()->sanitizeHtml()` en las vistas, siguiendo la recomendación de seguridad del propio `MarkdownEditor`. Alternativa descartada: `{!! Str::markdown(...) !!}` sin sanitizar, que expone HTML arbitrario.
- **Ruta y controlador:** añadir `PrivacyController` invocable y la ruta `Route::get('/privacidad', PrivacyController::class)->name('privacy.index')`, siguiendo el patrón de `ServicesController` y `StoreController`. Se pueden registrar alias de nombre (`privacy`, `privacy.show`) para compatibilidad con pruebas o enlaces existentes.
- **Vista:** crear `resources/views/privacy/index.blade.php` con `x-page-hero` y contenido en un contenedor con tipografía legible, mostrando un mensaje neutro si no hay aviso configurado.
- **Pie de página:** no mostrar el texto del aviso; mostrar únicamente un enlace a `/privacidad` cuando `hasPrivacyNotice()` sea verdadero.
- **Sitemap:** incluir `/privacidad` solo si está configurado; si no, omitirlo para no exponer una página vacía.

## Risks / Trade-offs

- [Riesgo] El saneado puede eliminar estilos en línea o etiquetas no permitidas del Markdown → Mitigación: documentar en el manual que el aviso admite formato básico (encabezados, listas, enlaces, negrita) y probar el renderizado.
- [Riesgo] Una URL nueva puede romper expectativas de enlaces antiguos → Mitigación: mantener el bloque en el pie y añadir alias de ruta si se detecta uso previo.
- [Riesgo] El editor Markdown de Filament permite adjuntos; si se habilitan sin disco `public`, las imágenes no se verán → Mitigación: desactivar adjuntos o fijar `->disk('public')`.

## Migration Plan

No hay migración de base de datos. Despliegue: actualizar código, limpiar cachés de Laravel/Filament y verificar `/privacidad` y el pie de página. Rollback: revertir a la versión anterior del código; la columna `privacy_notice` sigue siendo texto compatible.

## Open Questions

- Ninguna bloqueante. La elección de alias de ruta adicionales puede decidirse en la implementación sin cambiar specs.