# Design

## Context

Ver `proposal.md` — Why.

Estado actual relevante:

- `site_settings.map_image` es una columna `string` nullable, guardada por un `FileUpload` de Filament con `->disk('public')->directory('site')`; el valor almacenado es la ruta relativa, por ejemplo `site/mapa.jpg`.
- `App\Models\SiteSettings` no tiene casts, accesores ni Media Library; es un modelo Eloquent simple con caché invalidada al guardar.
- `resources/views/store/index.blade.php` pinta siempre un placeholder CSS/SVG con `aria-label="Referencia de ubicación de la tienda"`.
- El layout ya resuelve archivos del disco `public` con `Storage::disk('public')->url(...)` para el favicon, y ese es el patrón a seguir.
- Las pruebas de tienda verifican el `aria-label` del placeholder y la ausencia de hosts de mapas de terceros.

## Goals / Non-Goals

**Goals:**

- Mostrar la imagen configurada en la página de tienda sin cambiar el esquema de datos ni el flujo del panel.
- Degradar al placeholder actual cuando no haya imagen o el archivo no exista en el disco.
- Mantener la página sin solicitudes a servicios de mapas de terceros y sin JavaScript adicional.
- Cubrir el comportamiento con pruebas de feature antes de implementar.

**Non-Goals:**

- Mostrar la imagen en la portada: allí la sección de tienda no tiene bloque visual de mapa y añadirlo cambia el diseño, no solo la fuente de la imagen.
- Comprimir, redimensionar o recortar la captura al subirla; el archivo se sirve tal cual (ver riesgos).
- Migrar la imagen a Spatie Media Library, añadir recortes o edición de imagen.
- Automatizar nada en cPanel; el enlace publicado (`public_html/superoptica/storage` en producción) se verifica manualmente.

## Decisions

**1. Resolver la URL en la vista, no en el modelo.**
Hoy hay un solo consumidor. Un accesor en `SiteSettings` añadiría una dependencia de `Storage` al modelo y no aporta nada todavía; si más adelante otra vista necesita la imagen, se promueve a un método del modelo. Alternativa descartada: accesor `mapImageUrl()` desde el inicio.

**2. Usar `Storage::disk('public')->url($settings->map_image)`.**
Es exactamente el patrón del favicon y respeta el disco configurado en el campo, incluida la URL base de `APP_URL`. Alternativa descartada: concatenar `asset('storage/'.$path)`, que duplica la lógica del disco y se rompe si cambia la configuración.

**3. Verificar la existencia del archivo en el servidor antes de renderizar.**
La condición es `$settings->map_image && Storage::disk('public')->exists($settings->map_image)`. Evita que una ruta obsoleta (archivo borrado o reemplazado) deje un ícono de imagen rota. Alternativa descartada: confiar en `onerror` del navegador, que requiere JavaScript y muestra el fallo antes de corregirse.

`exists()` consulta el disco `public` (`storage/app/public`), no el enlace publicado `public/storage`. Por eso no cubre el caso de un enlace ausente o roto: el archivo existe, la vista renderiza la imagen y el navegador recibe 404. Esa condición es de infraestructura, no de datos, y no se intenta detectar en código; se verifica manualmente (ver riesgos).

**4. Conservar el placeholder como rama `@else`.**
El bloque actual (cuadrícula, pin, ciudad y dirección) se mantiene tal cual, con su `aria-label`, para no romper la prueba existente ni la spec de referencia visual.

**5. Imagen con proporción estable y carga diferida.**
El contenedor mantiene el redondeo y el borde actuales; la imagen usa `object-cover`, una proporción fija (`aspect-[16/9]`) y `loading="lazy"` / `decoding="async"`, de modo que una captura grande no provoque saltos de layout ni bloquee la carga inicial.

**6. Texto de ayuda en el panel.**
El campo recibe `->helperText('Se muestra en la página de tienda. Usa una captura en orientación apaisada (horizontal).')`. «Apaisada» se usa como sinónimo explícito de horizontal para que no se confunda con una captura vertical de móvil. No se añaden validaciones nuevas: el campo ya exige imagen y disco público.

**7. Pruebas con disco falso.**
Las pruebas usan `Storage::fake('public')`, escriben un archivo en `site/` y actualizan `map_image`; así se verifica la URL generada y el respaldo sin depender de archivos reales.

## Risks / Trade-offs

- **Enlace público ausente o roto en producción** → `exists()` ve el archivo en `superoptica-app/storage/app/public`, la vista renderiza la imagen, pero el navegador recibe 404 si `public_html/superoptica/storage` no existe o no apunta al destino correcto. La aplicación no puede distinguirlo. Mitigación: verificación manual documentada; abrir en el navegador `https://dtaamerica.com/superoptica/storage/site/<archivo>` y, si da 404 con el archivo presente, revisar el enlace en el Administrador de archivos y recrearlo según `docs/despliegue.md` (allí el `ln -s` es el procedimiento válido, no `storage:link`). Si las imágenes de producto ya se ven, el enlace está bien. Sin automatización.
- **Enlace local roto en este equipo** → `public/storage` es un junction que apunta a `C:\Users\Alexander\Music\Proyectos VS Code\superoptica\storage\app\public`, una ruta que ya no existe; cualquier imagen subida en local dará 404. Mitigación manual antes de probar: quitar el junction con `cmd /c rmdir public\storage` (evitar `Remove-Item -Recurse`, que puede vaciar el destino) y recrearlo con `php artisan storage:link`. No forma parte del cambio ni afecta a producción.
- **Capturas muy pesadas en móvil** → una captura de Google Maps puede pesar entre 2 y 8 MB. Con `loading="lazy"` no bloquea la carga inicial, pero al llegar al bloque consume datos del visitante, tarda en aparecer en conexiones lentas y empeora las métricas de carga; además ocupa espacio y transferencia en el hosting. Mitigación aceptada por ahora: la imagen se sirve tal cual y se recomienda comprimirla antes de subirla mediante el texto de ayuda y el manual. Si se vuelve un problema, se añade redimensionado con Intervention en una tarea aparte.
- **Imagen con proporción distinta a la esperada** → `object-cover` recorta los bordes. Se acepta porque una captura de mapa tolera el recorte y así se mantiene la altura del bloque.
- **Caché de ajustes** → no hay riesgo nuevo: la caché se invalida al guardar y la URL se calcula en cada render.

## Migration Plan

1. Desplegar el código; no hay migraciones ni cambios de datos.
2. Subir la captura desde Ajustes del sitio y abrir `/tienda` para comprobar que se muestra.
3. Verificar manualmente, una sola vez, la URL pública de esa captura (`https://dtaamerica.com/superoptica/storage/site/<archivo>`). Si responde 404 con el archivo presente en `superoptica-app/storage/app/public`, el enlace `public_html/superoptica/storage` está ausente o roto y se recrea según `docs/despliegue.md`. Esta comprobación es del usuario, no automatizada.
4. Reversión: volver a la versión anterior de `store/index.blade.php`; el dato `map_image` queda intacto y no estorba.
