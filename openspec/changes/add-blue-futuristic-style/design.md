# Design

## Context

Ver `proposal.md` para la motivación. El estado actual que condiciona el diseño:

- La identidad vive en dos sitios: los tokens de `resources/css/app.css` (`@theme`) y decenas de utilidades repetidas en las vistas. No hay clases de componente ni capa de efectos.
- Todas las superficies son blancas o `slate-50`; el azul aparece en botones, insignias y un halo detrás del sello.
- No hay animaciones reales: solo `transition` de hover. No se carga JavaScript propio más allá del bootstrap de Livewire.
- Presupuesto vigente: portada de ~225 KB sobre un límite de 500 KB; Lighthouse 100 en accesibilidad, buenas prácticas y SEO; sin desbordamiento a 360 px.
- Las fotos de producto se administran desde Filament y se desconoce si traen fondo blanco incorporado; el diseño debe funcionar en ambos casos.
- El despliegue es manual y `main` debe seguir idéntico a producción hasta la aprobación.

## Goals / Non-Goals

**Goals:**

- Un sistema de color con dos roles explícitos: **marco** (azul profundo, con vida) y **superficie de lectura** (claro, quieto).
- Efectos ambientales agradables y baratos: gradientes y partículas solo CSS, con una única perilla de intensidad para ajustar sin tocar vistas.
- Que la portada, el catálogo, los servicios, la tienda y la ficha de producto se sientan de la misma familia.
- Sostener accesibilidad, peso y comportamiento en móviles modestos.

**Non-Goals:**

- No se cambian tipografías, textos, rutas, contenido administrable ni el panel de Filament.
- No hay modo oscuro conmutables ni preferencia guardada: el sitio tiene una sola identidad.
- No se usan `<canvas>`, video de fondo, librerías de animación ni parallax por scroll.
- No se rediseña la estructura de las páginas, solo su capa visual.

## Decisions

### 1. Dos capas de color, no un tema oscuro

Se separan los roles en tokens nuevos, conservando los existentes:

```
MARCO (azul, con efectos)          SUPERFICIE (claro, quieto)
  --color-abyss  #05142a             --color-surface #ffffff
  --color-navy   #0b2545             --color-mist    #f3f7fd
  --color-brand  #0b5fd0             --color-line    #dbe6f4
  --color-azure  #2f7bff
  --color-sky    #9ad2ff  (texto secundario sobre azul)
```

Las tarjetas de producto, los precios, las tablas y los formularios usan siempre superficie clara. Alternativa descartada: tema oscuro global; rompe las fotos de producto sobre fondo blanco y dispara el riesgo de contraste.

### 2. El estilo se centraliza antes de tocar las vistas

`app.css` gana una capa de componentes con nombres de intención, y las vistas solo eligen rol:

| Clase | Uso |
|---|---|
| `.frame` | Contenedor azul (header, portada, bandas) |
| `.page-hero` | Cabecera azul compacta de páginas interiores |
| `.surface` | Tarjeta o panel de lectura claro |
| `.hairline` | Separador de 1–2 px con gradiente |
| `.fx-aurora`, `.fx-orbs`, `.fx-dust` | Capas decorativas |
| `.btn-primary`, `.btn-ghost` | Acciones sobre marco y sobre superficie |

Alternativa descartada: seguir con utilidades sueltas por vista; el próximo ajuste de identidad volvería a costar nueve archivos.

### 3. Efectos como capas decorativas detrás del contenido

```
+--------------------------------------------------+
| page-hero  (overflow-hidden, relative)           |
|                                                  |
|   [fx-aurora]  gradientes estáticos, z-0         |
|   [fx-orbs]    3 orbes, blur, z-0                |
|   [fx-dust]    2 capas de puntos, z-0            |
|   -------------------------------------------------
|   contenido real ........................ z-10   |
|   breadcrumb / h1 / intro                        |
+--------------------------------------------------+
```

- `fx-aurora`: 3 `radial-gradient` en capas, sin animación. Coste ~0.
- `fx-orbs`: 3 divs, `blur-3xl`, `transform: translate3d/scale` en 20–28 s, amplitud ≤ 24 px.
- `fx-dust`: patrón de puntos repetido en dos capas con desplazamiento lento (60–120 s).
- Todo con `aria-hidden="true"`, `pointer-events-none`, fuera del orden de tabulación.

Alternativa descartada: partículas en canvas; añade JavaScript, `requestAnimationFrame` y batería sin mejorar la percepción.

### 4. Una sola perilla de intensidad

La intensidad se expone como variables en `:root` (`--fx-opacity`, `--fx-dust-opacity`, `--fx-blur`). Ajustar “se siente forzado” es cambiar tres números en un archivo, no reescribir vistas. Reglas de contención:

- Máximo 3 orbes y 2 capas de polvo por página; opacidad ≤ 0.5.
- Efectos solo dentro de `.frame` y `.page-hero`.
- Nada de gradiente en párrafos, precios ni etiquetas; el gradiente de texto se reserva al sello “20 20” y al `h1` de portada, con color de respaldo sólido.
- Sin animación en tarjetas ni botones; el hover sigue siendo transición corta.

### 5. Header azul permanente sin JavaScript

Header `sticky` con fondo azul sólido y `hairline` inferior; navegación en `--color-sky`/blanco y estado activo con subrayado de gradiente. Al no depender del scroll no hay JavaScript ni parpadeo. Alternativa descartada: header transparente que se tiñe al bajar; requiere JS y contradice la regla de simplicidad.

### 6. Pie claro como cierre

El pie usa `--color-mist` con `hairline` superior y texto navy/slate. Es la única zona “de marco” que se queda clara, y funciona como descanso visual después de las bandas azules. La coherencia se logra con el mismo `hairline` y los mismos acentos.

### 7. Contraste y foco por superficie

- Texto principal sobre marco: blanco o `--color-sky` (nunca `--color-azure` para texto pequeño).
- Texto principal sobre superficie: `--color-navy`.
- Foco: anillo `--color-focus-light` sobre azul y `--color-brand` sobre claro, con `outline-offset` para que se vea sobre gradientes.
- Los titulares con gradiente llevan `background-color` de respaldo y tamaño grande.

### 8. Estrategia de pruebas

- Unitarias de CSS: los tokens nuevos existen, el bloque `prefers-reduced-motion` neutraliza animaciones, no se añaden imports de JS ni etiquetas `<canvas>`.
- Estructurales sobre HTML: header con rol de marco, `page-hero` presente en las cuatro páginas públicas, capas decorativas con `aria-hidden`.
- Contraste: prueba que calcula luminancia de los pares declarados (texto sobre marco y sobre superficie) y exige el mínimo AA.
- Manuales: revisión visual en 360 px, teclado, movimiento reducido y navegador sin JS.

### 9. Presupuesto de rendimiento

El rediseño no añade fuentes, imágenes ni dependencias. El CSS puede crecer hasta ~8 KB comprimidos; los efectos son gradientes y `transform`, sin red adicional. Se mide de nuevo con los recursos de la portada y se compara con el límite de 500 KB.

## Risks / Trade-offs

- **Fotos de producto con fondo blanco** → las tarjetas se mantienen claras; si traen fondo transparente, también funcionan. No se pone producto sobre azul.
- **“Se siente forzado” es subjetivo** → perilla única de intensidad, efectos limitados a cabeceras y revisión visual antes de fusionar.
- **Coste de pintura en Android modesto** → orbes reducidos a uno y polvo desactivado por debajo de 640 px; `blur` acotado y `will-change` solo en las capas animadas.
- **Contraste en degradados** → texto siempre sobre zona sólida o velo; el gradiente nunca es el fondo inmediato de un párrafo.
- **Regresión de accesibilidad** → la suite y Lighthouse se ejecutan antes de pedir aprobación; cualquier página por debajo de 100 se corrige antes de la demo.
- **Rama larga** → el cambio se revisa por capturas y demo local; `main` no se toca hasta la aprobación.

## Migration Plan

1. Todo el trabajo ocurre en `feat/blue-redesign`, con `main` intacto y producción sin cambios.
2. Al aprobar: ejecutar suite, Pint, `npm run build` y Lighthouse; actualizar `docs/verificacion.md` con los resultados.
3. Publicación manual según `docs/despliegue.md` (zip, extracción, `optimize` por cron). No hay despliegue automático.
4. Reversión: si algo falla en producción, se vuelve a subir el paquete de `main`; el cambio visual no toca base de datos ni contenido, así que revertir es solo código y assets.

## Open Questions

Ninguna que bloquee el diseño. La única incógnita —si las fotos de producto traen fondo blanco incorporado— se resuelve en la primera tarea de verificación y no altera el enfoque: las superficies de producto son claras en ambos casos.
