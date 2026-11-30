# Verificación de la implementación

- **Fecha:** 19 de noviembre de 2026
- **Cambio:** `add-showcase-site`
- **Entorno local:** Windows, PHP 8.3.36, Laravel 12, Livewire 3.8.11, Filament 4, SQLite en `database/espejuelos.sqlite`
- **Producción:** publicada el 17/11/2026 en cPanel compartido (`dtaameri`), sin SSH ni Terminal; ajustes de Livewire del 19/11/2026, login del panel confirmado el 20/11/2026

## Resultado general

| Comprobación | Comando | Resultado |
|---|---|---|
| Suite completa | `php artisan test` | **136 pruebas, 577 aserciones — 100 % en verde** |
| Formato | `php vendor/bin/pint --test` | Sin diferencias |
| Assets | `npm run build` | Compilado sin errores |
| Paquete de despliegue | `scripts/build-deploy.ps1` | Genera los dos zip y el resumen sin errores |
| OpenSpec | `openspec validate add-showcase-site --strict` | Cambio válido |
| Accesibilidad | Lighthouse en `/`, `/catalogo`, `/servicios`, `/tienda` | **100 / 100** en las cuatro páginas |
| Buenas prácticas | Lighthouse | **100 / 100** |
| SEO | Lighthouse | **100 / 100** |
| Peso de la home | Informe de red | **≈ 225 KB** (límite: 500 KB) |
| Móvil 360 px | Revisión en navegador | Sin desbordamiento horizontal |

## Producción

| Concepto | Valor |
|---|---|
| URL | `https://dtaamerica.com/superoptica` |
| Aplicación | `/home/dtaameri/superoptica-app` (fuera de `public_html`) |
| Carpeta publicada | `/home/dtaameri/public_html/superoptica` |
| Base de datos | `dtaameri_espejuelos` (la base `espejuelos`) |
| PHP | 8.3 (`ea-php83`) |
| Binario PHP del cron | `/usr/local/bin/ea-php83` |
| Enlace de imágenes | `public_html/superoptica/storage` → `superoptica-app/storage/app/public` |

Ejecutado en el servidor el 17/11/2026:

1. 11 migraciones aplicadas por un cron puntual (`deploy.log`).
2. `AdminUserSeeder` y `CatalogDataSeeder` ejecutados por cron.
3. `php artisan optimize` ejecutado por cron (configuración, rutas, vistas y Filament). Ese
   comando generó `routes-v7.php` y provocó el `405` de la portada; desde el 29/11/2026 se
   sustituye por `config:cache`, `view:cache` y `event:cache` (ver la sección de caché de rutas).
4. Enlace de `storage` creado con `ln -s` y verificado en el Administrador de archivos.
5. Cron puntuales borrados; queda solo `schedule:run` cada minuto.
6. Sitio comprobado en `/`, `/catalogo`, `/servicios`, `/tienda`, `/sitemap.xml`, `/up` y `/admin`.

La guía con los comandos exactos, el flujo de actualización y los problemas ya encontrados
está en [`docs/despliegue.md`](despliegue.md).

## Incidencias de Livewire en el subdirectorio

`/admin` quedó publicado, pero el formulario de acceso no respondía porque Livewire resolvía
sus dos URLs contra la raíz del dominio en lugar de `/superoptica`. Ambas se corrigieron y
quedaron cubiertas por pruebas:

| Síntoma | Causa | Corrección |
|---|---|---|
| El navegador pedía `https://dtaamerica.com/livewire/livewire.min.js` (404) y el formulario no enviaba nada | Livewire genera la URL del script desde la raíz cuando no encuentra su manifest publicado | `php artisan livewire:publish --assets` deja `public/vendor/livewire`; se sube en el zip público y en el de la aplicación (`superoptica-app/public/vendor/livewire`) |
| Tras el login, la acción iba a `https://dtaamerica.com/livewire/update` (404) | `getUpdateUri()` usa `toRoute(..., false)`, que descarta el base path | `AppServiceProvider` enlaza una subclase de `HandleRequests` que devuelve `url('/livewire/update')` |

Comprobado en producción:

- `https://dtaamerica.com/superoptica/vendor/livewire/livewire.min.js` → **200**.
- `https://dtaamerica.com/superoptica/livewire/update` → **419** (la ruta existe; falta el token CSRF), frente a **404** en la raíz.

Las credenciales sembradas (`ADMIN_EMAIL` / `ADMIN_PASSWORD`) se probaron en local con el
formulario real de Filament: autentican correctamente; el fallo nunca estuvo en la clave.
**Confirmado el 20/11/2026:** tras subir el parche de
`app/Providers/AppServiceProvider.php`, el login de `/admin` funciona en producción.

## Suite de pruebas

```
php artisan test
```

Cubre, entre otros:

- Visibilidad de productos publicados, borradores e inactivos.
- Filtros por URL (`marca`, `tipo`, `genero`, `material`, `forma`, `q`) y paginación.
- Búsqueda sin JavaScript y búsqueda en vivo de Livewire.
- Estados vacíos del catálogo y contacto por WhatsApp.
- Precio referencial en CUP con coma de miles y sin decimales.
- Ficha de producto: campos opcionales, galería, selector de color y enlace de WhatsApp con modelo y color.
- Conversiones WebP (`thumb`, `card`, `detail`) y carga diferida.
- Servicios activos, orden, ausencia de precios y CTA por servicio.
- Dirección completa, horarios con días cerrados, mapa sin terceros, `tel:` y `t.me`.
- Botón flotante de WhatsApp con etiqueta accesible.
- Ajustes del sitio, caché, validación, SEO, `sitemap.xml` y panel de Filament.
- Fuentes auto-hospedadas, favicon «20 20», textos alternativos y enlaces de contacto.
- Guía de despliegue, `.env` de producción y paquete generado por `scripts/build-deploy.ps1`
  (sin `.env`, `.sqlite`, `node_modules` ni dependencias de desarrollo).
- Acceso al panel con las credenciales sembradas, assets de Livewire publicados y URLs de
  assets y de actualización que conservan el subdirectorio `/superoptica`.

## Lighthouse

Ejecutado con el navegador integrado sobre el servidor local:

| Página | Accesibilidad | Buenas prácticas | SEO |
|---|---|---|---|
| `/` | 100 | 100 | 100 |
| `/catalogo` | 100 | 100 | 100 |
| `/servicios` | 100 | 100 | 100 |
| `/tienda` | 100 | 100 | 100 |

Sin fallos de contraste, etiquetas accesibles ni nombres inconsistentes.

## Peso de la home

Medido con `performance.getEntriesByType('resource')` y el documento:

| Recurso | Bytes |
|---|---|
| Documento HTML | 20 381 |
| CSS compilado | 73 920 |
| JavaScript | 59 519 |
| Inter (WOFF2 variable) | 48 556 |
| Space Grotesk (WOFF2 variable) | 22 588 |
| **Total** | **224 964 (≈ 225 KB)** |

Las imágenes del catálogo usan `loading="lazy"` y quedan fuera de este cálculo,
tal como exige la tarea 8.3.

## Comprobaciones manuales en navegador

- El catálogo filtra por los cinco criterios y conserva los filtros al paginar.
- La búsqueda sin JavaScript devuelve los mismos resultados que la búsqueda en vivo.
- Al cambiar de color en la ficha, cambian la imagen y el mensaje de WhatsApp.
- El botón flotante de WhatsApp recibe foco con `Tab` y muestra contorno visible.
- El mapa de la tienda es una referencia estática: no hay `iframe` ni solicitudes a
  Google Maps, OpenStreetMap, Mapbox o Bing al cargar.
- A 360 px no hay desplazamiento horizontal en `/`, `/catalogo`, `/servicios` ni `/tienda`.

## Conclusión

La suite completa pasa al 100 %, el formato está limpio, el cambio valida con
`openspec validate --strict`, las páginas públicas cumplen accesibilidad, SEO y peso, y el
sitio está publicado en cPanel. Las dos URLs de Livewire apuntan al subdirectorio y el login
de `/admin` está confirmado en producción el 20/11/2026. El cambio puede archivarse.

Toda actualización futura sigue el flujo de `docs/despliegue.md`: nuevo zip, extracción
sobre las carpetas existentes, borrado de `bootstrap/cache/*.php` y `migrate`/`config:cache`,
`view:cache` y `event:cache` por cron puntual.

## Prueba de estilo azul profundo (23 de noviembre de 2026)

- **Cambio:** `add-blue-futuristic-style`, rama local `feat/blue-redesign`.
- **Alcance:** solo presentación; no se tocó base de datos ni cPanel y todavía no se ha desplegado.
- **Decisión de estilo:** marcos y portada en azul profundo con gradientes y partículas, superficies de lectura claras.

| Comprobación | Comando | Resultado |
|---|---|---|
| Suite completa | `php artisan test` | **151 pruebas, 686 aserciones — en verde** |
| Formato | `php vendor/bin/pint --test` | Sin diferencias |
| Assets | `npm run build` | Compilado sin errores |
| OpenSpec | `openspec validate add-blue-futuristic-style --strict` | Cambio válido |
| Accesibilidad | Lighthouse en `/`, `/catalogo`, `/servicios`, `/tienda` | **100 / 100** en las cuatro páginas |
| Buenas prácticas | Lighthouse | **100 / 100** |
| SEO | Lighthouse | **100 / 100** |
| Peso de la portada | Informe de red | **211 459 B (~207 KB)** (límite: 500 KB) |

### Lighthouse

| Página | Accesibilidad | Buenas prácticas | SEO |
|---|---|---|---|
| `/` | 100 | 100 | 100 |
| `/catalogo` | 100 | 100 | 100 |
| `/servicios` | 100 | 100 | 100 |
| `/tienda` | 100 | 100 | 100 |

En la primera pasada Lighthouse detectó `text-slate-500` sobre el nuevo fondo `#f3f7fd` (4,43:1); se
oscureció a `text-slate-600` en el pie y en la sección de contacto de la tienda y la auditoría quedó limpia.

### Peso de la portada

Medido con `performance.getEntriesByType('resource')` más el documento:

| Recurso | Bytes |
|---|---|
| Documento HTML | 17 486 |
| CSS compilado | 63 310 |
| JavaScript | 59 519 |
| Inter (WOFF2 variable) | 48 556 |
| Space Grotesk (WOFF2 variable) | 22 588 |
| **Total** | **211 459 (~207 KB)** |

### Comprobaciones manuales en navegador

- **Movimiento reducido:** captura con `--force-prefers-reduced-motion`; la página queda quieta
  (aurora, orbes y polvo sin animar) y todo el contenido sigue visible.
- **360 px:** medidas en un marco de 360 px reales; `scrollWidth` es 360 en `/`, `/catalogo`,
  `/servicios`, `/tienda` y en la ficha de producto. Solo la capa decorativa `fx-aurora` sobresale
  de su contenedor y queda recortada por `overflow: hidden`.
- **Sin JavaScript:** el catálogo se renderiza completo y el formulario de búsqueda por `GET`
  devuelve resultados (`/catalogo?q=82278` → una tarjeta). La búsqueda en vivo es solo una mejora.
- **Teclado:** el primer `Tab` alcanza «Saltar al contenido»; el recorrido pasa por el logotipo,
  los cuatro enlaces de navegación, las llamadas a la acción y el pie, con anillo de foco visible
  (blanco sobre azul, azul de marca sobre superficie clara).
- **Intensidad de efectos:** valores finales `--fx-opacity: 0.45`, `--fx-dust-opacity: 0.35`,
  `--fx-blur: 64px`. En pantallas menores de 640 px queda un solo orbe y se oculta el polvo.

Los productos de ejemplo usados para revisar tarjetas y ficha se borraron después de la prueba
(`products=0`). La aprobación del jefe y el despliegue quedan pendientes.

## Ajuste de superficies y unión hero-banda (23 de noviembre de 2026)

- **Cambio:** `refine-blue-surfaces`, rama local `feat/blue-redesign`.
- **Alcance:** solo presentación; no se tocó base de datos ni cPanel y todavía no se ha desplegado.
- **Objetivo:** que el hero y la banda de servicios se lean como un mismo material con dos
  intensidades y que los fondos claros dejen el blanco puro sin afectar las fotos de producto.

### Tokens finales

| Token | Valor | Uso |
|---|---|---|
| `--color-surface` | `#f8fafd` | fondo de página y tarjetas `.surface` |
| `--color-mist` | `#eef4fb` | banda de tienda, pie y contacto |
| `--color-photo` | `#ffffff` | contenedor de foto en tarjeta, galería y miniaturas |
| `--color-band` | `#04101f` | base de la banda de servicios y final del fundido |
| `--seam-fade` | `6rem` | altura del fundido inferior del hero |

La banda usa `frame band` (sin `border-y` ni capas `fx-*`) y el hero del Home usa
`page-hero--home`, cuyo `::after` funde los últimos `6rem` hacia `--color-band`. El resto de
detalles pequeños (botones claros, foco, chips `brand-soft`, sellos) conserva su color.

Contraste comprobado sobre `--color-surface`: navy 14,72:1, slate-600 7,25:1 y marca 5,64:1.
Sobre `--color-band`, blanco y sky superan 11:1.

### Reversión

Bloque `/* Unión temporal hero-banda */` en `resources/css/app.css`:

1. `--seam-fade: 0` retira el fundido y mantiene el resto igual.
2. Quitar la clase `band` del marcado devuelve la banda al tratamiento anterior.
3. Restaurar los tokens de superficie si se quiere volver al blanco puro.

### Verificación

| Comprobación | Comando | Resultado |
|---|---|---|
| Suite completa | `php artisan test` | **156 pruebas, 728 aserciones — en verde** |
| Formato | `php vendor/bin/pint --test` | Sin diferencias |
| Assets | `npm run build` | Compilado sin errores |
| Accesibilidad | Lighthouse en `/`, `/catalogo`, `/servicios`, `/tienda` | **100 / 100** en las cuatro páginas |
| Buenas prácticas | Lighthouse | **100 / 100** |
| SEO | Lighthouse | **100 / 100** |
| Peso de la portada | Informe de red | **210 382 B (~205 KB)** (límite: 500 KB) |

### Peso de la portada

| Recurso | Bytes |
|---|---|
| Documento HTML | 17 182 |
| CSS compilado | 63 437 |
| JavaScript | 59 219 |
| Inter (WOFF2 variable) | 48 256 |
| Space Grotesk (WOFF2 variable) | 22 288 |
| **Total** | **210 382 (~205 KB)** |

### Comprobaciones manuales en navegador

- **1280 px:** la unión no dibuja costura; el hero se funde al tono de la banda y esta se percibe
  un paso más profunda, sin aurora, orbes ni polvo. Con y sin `--force-prefers-reduced-motion` el
  resultado estático es el mismo (el fundido no anima).
- **Con productos destacados:** el hero mantiene su fundido, la sección blanca de destacados queda
  entre ambos bloques y la banda conserva el estilo nuevo, como estaba previsto.
- **360 px:** medidas en un marco de 360 px reales; `scrollWidth` coincide con el ancho del
  contenido en `/`, `/catalogo`, `/servicios`, `/tienda` y la ficha, sin desplazamiento horizontal.
- **Zonas de producto:** la tarjeta y la galería usan `bg-photo` (#ffffff); el resto de superficies
  grandes usa el tono suave.

Los productos de ejemplo usados para revisar el caso con destacados se borraron después de la
prueba (`products=0`). La aprobación del jefe y el despliegue quedan pendientes.

## Imagen de referencia del mapa en la tienda (26 de noviembre de 2026)

- **Cambio:** `show-map-image`.
- **Alcance:** solo la página `/tienda` y el texto de ayuda del panel; sin migraciones, sin cambios de base de datos y sin cPanel.
- **Comportamiento:** si `map_image` existe y el archivo está en el disco `public`, la página muestra esa imagen; si no hay imagen o el archivo no existe, conserva el dibujo de referencia con el pin.

### Verificación

| Comprobación | Comando | Resultado |
|---|---|---|
| Suite completa | `php artisan test` | **160 pruebas, 739 aserciones — en verde** |
| Formato | `php vendor/bin/pint --test` | Sin diferencias |
| Assets | `npm run build` | Compilado sin errores (clase nueva `aspect-[16/9]`) |
| OpenSpec | `openspec validate show-map-image --strict` | Cambio válido |

### Comprobaciones en navegador

- **375 px:** `scrollWidth` = `innerWidth` = 375, sin desbordamiento; imagen de 291 × 163 dentro de un marco de 293 × 165 con `aspect-ratio: 16/9` y `object-fit: cover`.
- **1280 px:** `scrollWidth` = `innerWidth` = 1280; imagen de 468 × 262 en un marco de 470 × 264, misma proporción.
- **Respaldo:** sin imagen y con una ruta inexistente se ve el pin, la ciudad y la calle, y no se renderiza ningún `<img>` de la referencia.
- **Enlace local:** `public/storage` apuntaba a una ruta anterior del proyecto; se recreó y se comprobó con un archivo de prueba servido por HTTP 200.

La verificación en producción queda pendiente: tras subir la captura, comprobar `https://dtaamerica.com/superoptica/storage/site/<archivo>` según `docs/manual-operacion.md`.

## Caché de rutas en el subdirectorio (29 de noviembre de 2026)

- **Cambio:** `fix-subdirectory-route-cache`.
- **Alcance:** guía de despliegue, resumen del empaquetado y pruebas; sin migraciones, sin cambios de rutas, sin cambios de base de datos y sin acciones en cPanel.
- **Causa verificada:** `bootstrap/cache/routes-v7.php`, generado por `optimize` o `route:cache`, hacía que `GET https://dtaamerica.com/superoptica/` respondiera `405 Method Not Allowed` con `Allow: HEAD`. Al borrar solo ese archivo, la portada vuelve a responder `200 OK`.
- **Regla documentada:** producción usa únicamente `config:cache`, `view:cache`, `event:cache` y, si aplica, `blade-icons:cache`; no se ejecuta `optimize` ni `route:cache`.

### Verificación

| Comprobación | Comando | Resultado |
|---|---|---|
| Suite completa | `php artisan test` | **164 pruebas, 784 aserciones — en verde** |
| Formato | `php vendor/bin/pint --test` | Sin diferencias |
| OpenSpec | `openspec validate fix-subdirectory-route-cache --strict` | Cambio válido |
| Sintaxis del script | Parser de PowerShell sobre `scripts/build-deploy.ps1` | Sin errores |
| Ensamblado de compresión | Búsqueda de `System.IO.Compression.FileSystem` | Una sola llamada |

La prueba `HomePageTest::test_the_home_page_exposes_its_canonical_and_structured_data_from_the_home_route` fija `200 OK`, el `canonical` y el `jsonLd` de la portada en `route('home')`. La verificación manual en producción (borrar `routes-v7.php` y ejecutar los comandos de caché permitidos) queda pendiente y se realiza desde cPanel según `docs/despliegue.md`.


