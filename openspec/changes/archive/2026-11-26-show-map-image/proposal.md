# Proposal

## Why

El panel permite subir una «Imagen de referencia del mapa» en Ajustes del sitio, pero ninguna vista del sitio público lee ese valor: la página de tienda dibuja siempre un placeholder hecho con CSS y un ícono de pin. El administrador sube una captura, la guarda, y no pasa nada; la spec `store-contact` ya promete una «referencia visual de la ubicación», así que la funcionalidad quedó a medias entre el panel y el front-end.

## What Changes

- **La imagen configurada manda**: en `/tienda`, el bloque de referencia de ubicación muestra la imagen subida desde el panel cuando existe, servida desde el disco `public` con `Storage::disk('public')->url()`.
- **Respaldo intacto**: si no hay imagen configurada o el archivo ya no existe en el disco público, se conserva el placeholder CSS/SVG actual, de modo que la referencia visual nunca queda vacía.
- **Límite conocido del enlace público**: la comprobación de existencia se hace sobre el disco `public` (`storage/app/public`), no sobre el enlace publicado `public/storage` (en producción, `public_html/superoptica/storage`). Si ese enlace falta o está roto en el servidor, la vista sí renderiza la imagen pero el navegador recibe 404; la aplicación no puede detectarlo. La verificación y la corrección son manuales en cPanel y quedan documentadas, sin automatización.
- **Sin mapas de terceros**: la imagen se sirve como archivo estático del propio dominio; no se incrustan iframes ni se hacen solicitudes a servicios de mapas durante la carga.
- **Rendimiento móvil**: la imagen se marca con carga diferida y dimensiones estables para evitar saltos de layout en conexiones lentas.
- **Panel más claro**: el campo del panel recibe un texto de ayuda que indica que la imagen se muestra en la página de tienda y que debe ser una captura en orientación apaisada (horizontal).
- **Documentación alineada**: el manual de usuario aclara dónde se ve la imagen, la orientación recomendada y que el enlace del mapa es independiente; el manual de operación añade la comprobación manual de la URL pública.

## Capabilities

### New Capabilities

Ninguna.

### Modified Capabilities

- `store-contact`: la referencia visual de la ubicación pasa a usar la imagen configurada en el panel, con el dibujo estático como respaldo, y se mantiene la prohibición de cargar mapas de terceros.
- `site-settings`: la configuración editable del sitio incluye explícitamente la imagen de referencia del mapa, y sus cambios se reflejan en el sitio público en la siguiente carga.

## Impact

- `resources/views/store/index.blade.php`: el bloque de referencia de ubicación elige entre imagen configurada y placeholder.
- `app/Filament/Pages/ManageSiteSettings.php`: texto de ayuda del campo `map_image` (sin cambios de esquema).
- `tests/Feature/StorePageTest.php`: pruebas de imagen visible, respaldo sin imagen y ausencia de mapas de terceros.
- `docs/manual-usuario.md`: aclaración sobre dónde se ve la imagen y la orientación recomendada.
- `docs/manual-operacion.md`: verificación manual del enlace de imágenes y de la URL pública de la captura.
- Sin migraciones, sin cambios de rutas ni de base de datos, y sin acciones en cPanel.
