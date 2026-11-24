# Proposal

## Why

En la portada, el hero y la banda de servicios son dos bloques azules que se perciben como piezas distintas: el degradado se reinicia, hay una línea de costura y solo el hero lleva capas ambientales. El salto se siente crudo. Además, las superficies claras usan blanco puro y generan un brillo incómodo en pantallas grandes.

Es un ajuste temporal: cuando el cliente entregue la imagen definitiva del hero, la unificación debe poder retirarse con un cambio mínimo.

## What Changes

- **Continuidad entre bloques azules**: la banda de servicios pasa a ser una continuación del hero, no un bloque aparte. Comparte el mismo lenguaje de degradado, pierde el borde de costura y recibe un fundido suave en la unión.
- **Distinción por profundidad**: la banda queda un paso más oscura que el hero y sin aurora, orbes ni polvo. La jerarquía la marcan el tono y el contenido, no un corte de color. Se mantienen intactos márgenes, distancias, tamaños de fuente y estructura.
- **Superficies claras más suaves**: los fondos grandes y las tarjetas dejan el blanco puro por un tono levemente azulado. No se tocan detalles pequeños ni las zonas de producto, que siguen en blanco para no alterar las fotos.
- **Reversión en un solo punto**: la profundidad de la banda y la altura del fundido viven en variables CSS; ponerlas a cero devuelve el estado anterior cuando llegue la imagen final.
- **Contraste revalidado**: se ajustan las pruebas de contraste y Lighthouse para confirmar que el nuevo tono suave sigue cumpliendo AA.

## Capabilities

### New Capabilities

Ninguna.

### Modified Capabilities

- `brand-experience`: la paleta deja de exigir blanco puro como fondo dominante y pasa a admitir tonos claros suaves con el mismo contraste; se añade el requisito de continuidad visual entre secciones azules adyacentes.

## Impact

- `resources/css/app.css`: tokens de superficie y mist, nuevo tono de banda, fundido de unión y bloque reversible.
- `resources/views/home.blade.php`: sección de servicios sin el borde de costura y con la nueva clase de banda.
- Vistas que usan `bg-surface`/`bg-mist` como fondo grande: `components/layout.blade.php`, `services/index.blade.php`, `store/index.blade.php`, `catalog/index.blade.php`.
- `components/product-card.blade.php`: el contenedor de la foto se mantiene en blanco puro.
- Pruebas: `ColorContrastTest`, `AmbientEffectsTest`, `ProductSurfaceTest`, `PageFrameTest` y una prueba nueva de continuidad de banda.
- `docs/verificacion.md`: resultados de la nueva verificación.
- Sin cambios de datos, rutas, panel ni cPanel.
