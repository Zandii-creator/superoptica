# Proposal

## Why

El sitio cumple su función, pero su identidad visual se percibe como "limpia y clínica": el blanco ocupa casi todo el fondo y el azul queda reducido a botones, insignias y un halo detrás del sello. El cliente quiere más azul y más vida —gradientes y partículas flotando— para que el futurismo que la marca ya declara en su propósito se vea, no solo se lea. Conviene resolverlo ahora, antes de que se cargue más contenido y mientras el sitio sigue siendo un prototipo en local.

## What Changes

- Nuevo lenguaje visual **"azul profundo en los marcos, lectura en claro"**: header, portada, bandas intermedias y pie de página pasan a azul profundo; las superficies de lectura quedan en blanco o azul muy claro; las tarjetas de producto se mantienen claras para que las fotos sigan sobre su fondo natural.
- Efectos ambientales **solo CSS**: malla de gradientes, orbes difusos flotando y partículas tipo polvo estelar, sin `<canvas>`, sin librerías y sin JavaScript adicional. Todo se detiene con `prefers-reduced-motion` y se aligera en pantallas pequeñas.
- Acentos de gradiente en el sello "20 20", los titulares de portada y las llamadas a la acción; anillo de foco con variante clara para fondos azules.
- Ampliación de los tokens de tema (azul profundo, azul eléctrico, azul de niebla) **conservando** `--color-navy`, `--color-brand`, `--color-brand-dark`, `--color-brand-soft` y `--font-display`.
- **BREAKING** (visual, no de datos): cambia el requisito de paleta. El blanco deja de ser el color dominante global y pasa a dominar únicamente las superficies de lectura.
- **Prototipo sin publicar**: el trabajo se desarrolla y evalúa en local, en la rama `feat/blue-redesign`; no se despliega hasta que el jefe lo vea y lo apruebe.

## Capabilities

### New Capabilities

Ninguna. Los efectos ambientales son expresión de la identidad de marca y pertenecen a la capacidad existente.

### Modified Capabilities

- `brand-experience`: el requisito "Paleta blanco y azul" pasa a exigir azul profundo en marcos y portada, con blanco o azul de niebla en las superficies de lectura; se añaden requisitos de efectos ambientales accesibles y de rendimiento para las animaciones.

## Impact

- **Código:** `resources/css/app.css` (tokens, gradientes, animaciones y reglas de movimiento reducido), `resources/views/components/layout.blade.php` (header, pie, `theme-color`), `home.blade.php`, `catalog/index.blade.php`, `products/show.blade.php`, `services/index.blade.php`, `store/index.blade.php`, `components/product-card.blade.php`, `components/whatsapp-button.blade.php` y las vistas de Livewire que muestran imágenes o estados vacíos.
- **Sin cambios** en rutas, base de datos, modelos, migraciones, contenido administrable ni integraciones externas.
- **Pruebas:** `AssetsTest` verifica los tokens de identidad; se añaden pruebas de contraste, de foco visible y de respeto a `prefers-reduced-motion`. La suite existente (136 pruebas) debe seguir en verde.
- **Rendimiento y accesibilidad:** la portada debe mantenerse por debajo de 500 KB (hoy ~225 KB) y conservar Lighthouse 100 en accesibilidad, buenas prácticas y SEO.
- **Operación:** sin CI/CD ni despliegue automático. `main` permanece idéntico a lo publicado; el cambio solo llega a producción cuando el usuario lo apruebe y ejecute el flujo manual de `docs/despliegue.md`.
