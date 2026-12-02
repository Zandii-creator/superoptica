# Tasks

## 1. Clave de ícono en las redes sociales

- [x] 1.1 Añadir en `tests/Feature/SiteSettingsTest.php` una prueba que exija que `socialLinks()` devuelva `icon` con `instagram` y `facebook` cuando ambas URLs están configuradas, y que omita la red vacía; ejecutar `& $php artisan test --filter=SiteSettingsTest` y confirmar que falla.
- [x] 1.2 Agregar la clave `icon` en `App\Models\SiteSettings::socialLinks()` y verificar que la prueba nueva y el resto de `SiteSettingsTest` pasan.

## 2. Componente de íconos y footer

- [x] 2.1 Añadir en `tests/Feature/PageFrameTest.php` una prueba que renderice la portada con WhatsApp, teléfono, Telegram, Instagram y Facebook configurados y exija, para cada enlace del bloque «Contacto», un `<svg` con `aria-hidden="true"` y el texto del canal; ejecutar `& $php artisan test --filter=PageFrameTest` y confirmar que falla.
- [x] 2.2 Crear `resources/views/components/contact-icon.blade.php` con los glifos `whatsapp`, `phone`, `telegram`, `instagram` y `facebook`, más el respaldo `link`; verificar con una prueba de render del componente para un nombre desconocido y con `& $php vendor/bin/pint --test`.
- [x] 2.3 Aplicar el componente en los cinco enlaces del bloque «Contacto» de `resources/views/components/layout.blade.php` con `inline-flex items-center gap-2` y el SVG `shrink-0`; verificar que la prueba de 2.1 pasa y que no se agregan colores propios (todo con `currentColor`).
- [x] 2.4 Revisar el footer en el navegador integrado a 360 px y a 1280 px: el ícono no provoca desplazamiento horizontal, el texto sigue legible y WhatsApp conserva su color de marca.

## 3. Verificación final

- [x] 3.1 Ejecutar `& $php vendor/bin/pint --test` y `& $php artisan test` completos y confirmar que la suite pasa al 100%.
- [x] 3.2 Ejecutar `openspec validate footer-contact-icons --strict` y confirmar que no hay errores ni advertencias.

## Workflow follow-up

- Archivar el cambio con `openspec archive` una vez implementado y verificada la suite.
