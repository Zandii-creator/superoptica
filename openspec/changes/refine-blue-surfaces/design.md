# Design

## Context

Ver `proposal.md` para el motivo. El estado actual que condiciona la solución:

- `.frame` y `.page-hero` comparten una sola regla: base `--color-abyss`, dos radiales y un `linear-gradient(135deg)` con paradas relativas a la caja. Al comprimirse en una banda baja, la rampa se reinicia y se ve más contrastada.
- Solo el hero lleva las capas `fx-aurora`, `fx-orbs` y `fx-dust`. La banda de servicios es `.frame` a secas y además lleva `border-y border-white/10`, que dibuja la costura.
- `--color-surface` es a la vez fondo de página y fondo de tarjeta; vale `#ffffff`. `--color-mist` vale `#f3f7fd`.
- Las zonas de producto usan `bg-white` literal en la tarjeta y en la galería; son las únicas que deben seguir en blanco puro.
- Restricciones: solo CSS, sin JavaScript nuevo, `prefers-reduced-motion`, AA, 360 px, home por debajo de 500 KB.

## Goals / Non-Goals

**Goals:**

- Que hero y banda se lean como un mismo material con dos intensidades, no como dos bloques.
- Distinción por profundidad y textura, sin línea ni salto de color.
- Bajar el brillo de los fondos grandes sin tocar las fotos de producto.
- Dejar la unificación en un bloque reversible de una o dos variables.

**Non-Goals:**

- Rediseñar el hero, cambiar textos, jerarquía, márgenes o tamaños de letra.
- Introducir imágenes, fuentes, JavaScript o dependencias.
- Cambiar la estructura del Home o el orden de sus secciones.

## Decisions

**1. Fundido del hero hacia el tono de la banda.** Se añade un modificador `page-hero--home` con un `::after` que va de transparente a `--color-band` en los últimos `--seam-fade`. Se coloca por encima de las capas `fx-*` y por debajo del contenido (`z-index` intermedio), así apaga los efectos en la base sin oscurecer el texto.

- Alternativa descartada: envolver hero y banda en un contenedor único. Si hay productos destacados, la sección blanca quedaría dentro del azul y cambiaría el diseño.
- Alternativa descartada: fundido solo dentro de la banda. No puede igualar el color inferior del hero, que varía en horizontal, y la costura seguiría ahí.

**2. La banda deja de reiniciar el degradado.** La sección de servicios pasa a `.frame.band`: conserva la base de `.frame` (aislamiento, recorte, texto claro) pero sustituye el degradado de 135° por un tono sólido `--color-band` con un radial azul muy tenue arriba a la izquierda. Sin capas ambientales y sin `border-y`.

- Alternativa descartada: reutilizar el mismo degradado 135°. Es justo lo que produce la diferencia entre ambos bloques.
- Alternativa descartada: darle aurora atenuada. Compite con el hero y vuelve la sensación de dos bloques.

**3. Profundidad como señal de sección.** `--color-band: #04101f`, más profundo que `--color-abyss: #05142a`. El hero termina fundido en ese tono y la banda lo continúa en sólido; la distinción la da el contraste con la parte luminosa del hero y la ausencia de efectos, no un borde. Blanco y `--color-sky` sobre ese tono superan 11:1.

**4. Reversión en un bloque.** El fundido y el tono quedan en un comentario `/* Unión temporal hero-banda */` con dos perillas: `--seam-fade` (por defecto `6rem`) y `--color-band`. Poner `--seam-fade: 0` retira el fundido; quitar `.band` del marcado devuelve la banda al tratamiento anterior. Nada más depende de ello.

**5. Superficies claras suaves.** `--color-surface: #f8fafd`, `--color-mist: #eef4fb` y un token nuevo `--color-photo: #ffffff`.

- `surface` baja ~2,5 % de luminosidad: quita el blanco clínico y conserva navy 14,72:1, slate-600 7,25:1 y marca 5,64:1.
- `mist` baja un paso más para que la banda clara y el pie sigan separándose de las tarjetas.
- `photo` deja explícito el blanco puro de las zonas de producto (`product-card`, galería principal y miniaturas).

Alternativas descartadas: `#fafcfe` es casi imperceptible; `#f0f4f9` acerca demasiado `surface` y `mist` y ensucia la separación.

**6. Detalles pequeños intactos.** Botón claro, anillo de foco, chips `brand-soft`, enlace de salto y sellos conservan su color actual; no son superficies grandes y no aportan resplandor.

**7. Verificación automatizada.** Se amplía `ColorContrastTest` con los pares nuevos, se añade una prueba de continuidad de banda (clase, ausencia de `border-y`, ausencia de `fx-*`, presencia de `--seam-fade`) y otra que exige `surface`/`mist` no blancos y `photo` blanco. `AmbientEffectsTest` y `ProductSurfaceTest` se ajustan al nuevo contrato.

## Risks / Trade-offs

- **La banda puede leerse como un pozo negro** → radial azul tenue, tarjetas blancas y revisión visual a 1280 y 360 px; si molesta, `--color-band` sube un paso sin tocar nada más.
- **El contenedor blanco de la foto puede recortarse sobre la tarjeta suave** → la diferencia es de ~2,5 % y el contenedor coincide con el fondo blanco de la foto; se revisa en catálogo y ficha antes de cerrar.
- **El fundido puede apagar demasiado los efectos del hero** → el degradado ocupa solo la franja inferior y queda por debajo del contenido; se verifica con y sin movimiento reducido.
- **Regresión de contraste** → pruebas de contraste y Lighthouse en las cuatro páginas públicas.
- **Coste de reversión** → se limita a dos variables y una clase, documentado en el propio CSS.

## Migration Plan

1. Cambios solo locales; compilar con `npm run build` y validar la suite.
2. Lighthouse y peso de la home antes de dar por cerrado.
3. El despliegue sigue siendo manual por `docs/despliegue.md` cuando el cliente apruebe; no hay migración de datos.
4. Rollback: revertir el commit o poner `--seam-fade: 0` y restaurar los tokens anteriores.
