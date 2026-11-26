# Tasks

## 1. Pruebas de la referencia visual (primero; 1.1 en rojo, el resto como red de seguridad)

- [x] 1.1 En `tests/Feature/StorePageTest.php`, añadir `test_the_store_page_shows_the_configured_map_image`: usar `Storage::fake('public')`, escribir `site/mapa-tienda.jpg`, guardar `map_image` y pedir `/tienda`; afirmar que el HTML contiene un `<img` cuyo `src` es `Storage::disk('public')->url('site/mapa-tienda.jpg')` y que tiene `alt` no vacío. Verificación: la prueba falla con el código actual porque la vista no renderiza ninguna imagen.
- [x] 1.2 Añadir `test_the_store_page_falls_back_to_the_static_reference_without_an_image`: con `map_image` en `null`, `/tienda` muestra el placeholder (`aria-label="Referencia de ubicación de la tienda"`) y no un `<img>` de la referencia. Verificación: pasa hoy y debe seguir pasando tras la implementación; es la prueba de no regresión del respaldo.
- [x] 1.3 Añadir `test_the_store_page_falls_back_when_the_map_image_file_is_missing`: con `map_image = 'site/mapa-eliminado.jpg'` y sin crear ese archivo, `/tienda` muestra el placeholder y no contiene un `<img>` cuyo `src` apunte a `site/mapa-eliminado.jpg`. Verificación: pasa hoy y debe seguir pasando; evita que la implementación muestre una imagen rota.
- [x] 1.4 Ampliar `test_the_store_page_does_not_load_third_party_maps_on_the_initial_request` para ejecutarse también con una imagen configurada: comprobar que no aparece `<iframe` ni ninguno de los hosts de mapas (`maps.googleapis.com`, `google.com/maps/embed`, `openstreetmap.org/export`, `mapbox.com`, `bing.com/maps`). Verificación: pasa hoy y debe seguir pasando; confirma que la captura se sirve como archivo propio.

## 2. Implementación en la página de tienda

- [x] 2.1 En `resources/views/store/index.blade.php`, calcular una sola vez `$mapImageUrl = $settings->map_image && Storage::disk('public')->exists($settings->map_image) ? Storage::disk('public')->url($settings->map_image) : null;`. Verificación: las pruebas 1.1 y 1.3 pasan.
- [x] 2.2 Renderizar la imagen cuando `$mapImageUrl` no sea nulo: conservar el contenedor con `relative overflow-hidden rounded-2xl border border-line`, añadir `aspect-[16/9]` y colocar dentro `<img>` con `class="h-full w-full object-cover"`, `loading="lazy"`, `decoding="async"` y `alt="Referencia de ubicación de la tienda: <ciudad o Ciego de Ávila>"`. Verificación: la prueba 1.1 y `AssetsTest::test_every_image_has_an_alt_attribute` pasan; en `/tienda` a 375 px y a 1280 px la captura llena el marco sin deformarse (recorte en los bordes por `object-cover`), sin ícono de imagen rota y sin salto de altura al cargar.
- [x] 2.3 Mantener el placeholder CSS/SVG en la rama sin imagen, sin cambios en su marcado, textos ni `aria-label`. Verificación: las pruebas 1.2 y 1.3 pasan; en `/tienda` sin imagen y con ruta inexistente se ven el pin, la ciudad y la calle, y no aparece ningún `<img>` de la referencia.

## 3. Panel y documentación

- [x] 3.1 Añadir al campo `map_image` de `app/Filament/Pages/ManageSiteSettings.php` el texto de ayuda `Se muestra en la página de tienda. Usa una captura en orientación apaisada (horizontal).`; añadir en `tests/Feature/Filament/SiteSettingsPageTest.php` una aserción `assertSee('orientación apaisada')` sobre la página de ajustes. Verificación: la aserción nueva y el resto de `SiteSettingsPageTest` pasan.
- [x] 3.2 Actualizar `docs/manual-usuario.md`, sección 3.6: indicar que la imagen se ve en la página de tienda y contacto (`/tienda`), que debe ser una captura en orientación apaisada (horizontal) y que el enlace del mapa es independiente de la imagen. Verificación: releer la sección y confirmar que nombra `/tienda`, la orientación y la independencia del enlace.
- [x] 3.3 Añadir en `docs/manual-operacion.md` una comprobación manual: tras subir la imagen, abrir `https://dtaamerica.com/superoptica/storage/site/<archivo>`; si responde 404 con el archivo presente en `superoptica-app/storage/app/public`, revisar y recrear el enlace `public_html/superoptica/storage` según `docs/despliegue.md`, sin automatizar. Verificación: releer la rutina y confirmar que la URL, la ruta del enlace y la referencia a `docs/despliegue.md` son correctas.

## 4. Verificación final

- [x] 4.1 Ejecutar `& $php artisan test` y confirmar la suite completa en verde.
- [x] 4.2 Ejecutar `& $php vendor/bin/pint --test` y `openspec validate show-map-image --strict` y confirmar que ambos pasan sin errores.

## Workflow follow-up

- Archivar el cambio con el flujo de OpenSpec una vez revisados los resultados.
- Recordar al usuario la verificación manual del enlace `public_html/superoptica/storage` en producción y la recreación del junction local antes de probar imágenes en este equipo.
