# Tasks

## 1. Pruebas del aviso en Markdown

- [x] 1.1 Añadir en `tests/Feature/SiteNoticesTest.php` una prueba que verifique que el aviso de privacidad se renderiza como HTML saneado a partir de Markdown y comprobar que falla antes de la implementación.
- [x] 1.2 Añadir en `tests/Feature` una prueba de la ruta `/privacidad` que verifique código 200 y presencia del aviso renderizado cuando está configurado, y 404 o mensaje neutro cuando no lo está.

## 2. Modelo y panel

- [x] 2.1 Cambiar `privacy_notice` de `Textarea` a `MarkdownEditor` en `app/Filament/Pages/ManageSiteSettings.php` y verificar que `tests/Feature/Filament/SiteSettingsPageTest.php` sigue pasando.
- [x] 2.2 Añadir en `app/Models/SiteSettings.php` el método `privacyNoticeHtml()` (y su accessor) que devuelva `str(...)->markdown()->sanitizeHtml()`, y verificar la prueba del modelo.

## 3. Ruta, controlador y vista dedicada

- [x] 3.1 Crear `app/Http/Controllers/PrivacyController.php` invocable y registrar `Route::get('/privacidad', ...)->name('privacy.index')` en `routes/web.php`, verificando la prueba de ruta.
- [x] 3.2 Crear `resources/views/privacy/index.blade.php` con `x-page-hero` y renderizado saneado del aviso, verificando la prueba de `/privacidad`.

## 4. Pie de página y sitemap

- [x] 4.1 Actualizar `resources/views/components/layout.blade.php` para mostrar únicamente un enlace a `/privacidad` cuando `hasPrivacyNotice()` sea verdadero (sin renderizar el texto del aviso), verificando las pruebas de pie de página.
- [x] 4.2 Actualizar `resources/views/sitemap.blade.php` para incluir `/privacidad` solo si hay aviso configurado, verificando la prueba de sitemap si se añade.

## 5. Documentación

- [x] 5.1 Actualizar `docs/manual-usuario.md` para explicar el formato Markdown del aviso y la página dedicada, verificando que las referencias a rutas y campos coinciden.

## 6. Verificación final

- [x] 6.1 Ejecutar `& $php artisan test` y `& $php vendor/bin/pint --test`, y corregir hasta que ambas pasen.