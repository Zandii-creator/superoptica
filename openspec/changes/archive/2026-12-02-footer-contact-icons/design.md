# Design

## Context

Ver `proposal.md - Why`. El bloque «Contacto» del footer (`resources/views/components/layout.blade.php`) compone cinco enlaces con tres fuentes de datos distintas: WhatsApp y teléfono con condicionales propios, Telegram desde `SiteSettings::telegramUrl()` y las redes desde `SiteSettings::socialLinks()`, que devuelve `label` y `url`. El proyecto no usa librería de íconos: `x-service-icon` resuelve glifos con un mapa de `path` SVG inline y el botón flotante de WhatsApp guarda su propio path. No hay JavaScript implicado y la carga inicial debe mantenerse por debajo de 500 KB.

## Goals / Non-Goals

**Goals:**
- Un componente que resuelva el glifo correcto por canal con `currentColor` y un respaldo genérico.
- Que el modelo entregue la clave del ícono junto a cada red social configurada.
- Que el footer siga siendo legible a 360 px y que los lectores de pantalla no anuncien los íconos.

**Non-Goals:**
- No se reutiliza el componente en el botón flotante de WhatsApp ni en otras vistas con canales de contacto.
- No se agregan ni modifican campos del panel de administración.
- No se instala ninguna dependencia de íconos ni se introducen sprites o fuentes de íconos.

## Decisions

**1. SVG inline en un componente `x-contact-icon`, no una librería.**

Alternativas: `blade-icons` con `simple-icons` (glifos de marca exactos, pero suma dependencia, build y un catálogo completo para cinco glifos), o reutilizar `x-service-icon` (mezcla semántica de servicios con canales de contacto y obligaría a cargarle glifos de marca).

Se elige un componente nuevo con un mapa de cinco entradas más una de respaldo. Mantiene el patrón ya usado en el proyecto, no agrega peso de red y deja el tamaño y el color bajo control del llamador.

**2. Glifos de marca rellenos (`fill="currentColor"`) y el teléfono de trazo (`stroke="currentColor"`).**

Los logotipos de WhatsApp, Telegram, Instagram y Facebook se reconocen por su silueta rellena; dibujarlos a trazo a 16 px los vuelve ilegibles. El teléfono funciona mejor como trazo de 1.5 px, igual que `x-service-icon`. El tamaño base es `h-4 w-4 shrink-0`, coherente con `text-sm` del bloque.

**3. `socialLinks()` devuelve `icon` junto a `label` y `url`.**

Alternativa: mapear la etiqueta a un glifo dentro de la vista. Se descarta porque la etiqueta es un texto de presentación y no una identidad estable, y porque el modelo ya centraliza qué redes existen; una red futura se agrega en un solo lugar y la vista no cambia. La clave desconocida o ausente cae en el glifo genérico `link`, de modo que nunca queda un enlace sin ícono.

**4. El path de WhatsApp se comparte por valor, no por referencia.**

El botón flotante conserva su path actual; el componente recibe una copia del mismo trazado. Se acepta la duplicación para no alterar el botón flotante en este cambio; queda anotado como deuda si más adelante se unifican.

**5. Marcado del enlace: `inline-flex items-center gap-2` con el SVG decorativo.**

El ícono va antes del texto, `aria-hidden="true"` y `focusable="false"`, sin `aria-label` adicional. El nombre accesible del enlace sigue siendo el texto y el anillo de foco no cambia. No se usan íconos como única etiqueta.

## Risks / Trade-offs

- **Ancho extra en móvil** → `shrink-0` en el SVG y `gap-2`, verificando el footer a 360 px junto con el cambio abierto `mobile-layout-density`.
- **Deriva del path de WhatsApp duplicado** → el componente es la fuente para el footer; si el glifo cambia, se actualizan ambos.
- **Glifos de marca con licencias distintas** → se toman trazados de `simple-icons` (CC0) y se copian inline, sin agregar la dependencia ni atribución en el HTML.
- **Red social nueva sin glifo** → el respaldo `link` evita el hueco visual y la prueba cubre ese caso.
- **Contraste** → al heredar `currentColor`, el ícono mantiene el contraste que ya cumple el texto; no se agregan colores por red.

## Migration Plan

Sin migración de datos. El cambio es de vistas y modelo: se publica con el despliegue normal de archivos y, si algo falla, se revierte quitando el componente y restaurando el bloque del footer. El respaldo genérico hace que la vista tolere datos antiguos sin romperse.
