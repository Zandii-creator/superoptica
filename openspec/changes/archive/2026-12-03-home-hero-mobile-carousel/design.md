# Design

## Context

Ver `proposal.md - Why` y el delta de `brand-experience`. Lo que condiciona el enfoque:

- La portada y las vistas Catálogo/Tienda comparten el componente `x-page-hero`, pero la portada tiene un hero propio (`page-hero--home`) con dos columnas y un sello decorativo.
- El hero de la portada se apila por debajo de `md` y pasa a dos columnas desde `md`; el corte del cambio es `lg` (1024 px).
- La primera iteración del carrusel ya existe con un botón `Pausar carrusel`, dos puntos y un `setInterval` de 5 s. Esta revisión sustituye ese control por barras de progreso y pausa por gesto.
- El hero lleva la capa `.page-hero--home::after`, un fundido de 6 rem con `z-index: 5` que se dibuja encima del contenido.
- La copy de los heroes de Catálogo y Tienda está escrita directamente en sus vistas Blade.
- No hay framework de JavaScript: `resources/js/app.js` importa `bootstrap.js` y el módulo del carrusel.

## Goals / Non-Goals

**Goals:**

- Mantener el hero de escritorio exactamente como está.
- Un único `h1` en la portada en todos los anchos.
- Reducir la altura del hero móvil: paneles a sangre, sin tarjeta, con padding exterior cero y un fundido inferior de 2 rem.
- Que el carrusel siga siendo navegable y comprensible sin JavaScript, aunque el autoplay no arranque.
- Un comportamiento de historia: barras de progreso, pausa al mantener pulsado y reanudación al soltar, sin control visible.

**Non-Goals:**

- No se toca el hero de Catálogo, Tienda, Servicios ni la ficha de producto.
- No se añaden ajustes nuevos en Filament ni se parametriza el intervalo desde el panel.
- No se introduce ninguna librería de carruseles ni de animación.

## Decisions

### D1. Dos variantes de marcado, no una estructura adaptable

La portada conserva la columna de escritorio con sus elementos (`hidden ... lg:*`) y el carrusel con `lg:hidden`. El coste es duplicar el HTML de los heroes (~1,5 KB sin imágenes) y el beneficio es que cada variante conserva su jerarquía, sus estilos y su orden de tabulación.

Alternativas: un único marcado que cambie de grid a carrusel por CSS obliga a pelear con el `overflow` del hero y con `scroll-snap` en escritorio; un componente parametrizado para ambos casos termina con más condicionales que marcado.

### D2. Deslizamiento nativo con `scroll-snap` y paneles a sangre

El carrusel es un contenedor `flex` con `overflow-x-auto`, `snap-x snap-mandatory`, `overscroll-x-contain` y la barra de scroll oculta; cada panel usa `snap-center shrink-0 basis-full`. El controlador mueve el contenedor con `scrollTo({ left, behavior: 'smooth' })` calculado desde el panel, nunca con `scrollIntoView`.

Los paneles no son tarjetas: sin borde, sin `bg-white/5` y sin esquinas redondeadas. El contenedor del hero pierde el padding exterior por debajo de `lg` (`px-0 pt-0 pb-0`) y lo recupera en escritorio (`lg:px-6 lg:py-24`); el panel aporta su propio aire con `px-5 pt-10 pb-10`. El texto queda a la izquierda y la acción se centra con `flex justify-center`; el panel es una columna `flex` y la acción se ancla al fondo con `mt-auto` para que ambos botones queden a la misma altura al deslizar. El track estira los paneles a la altura del más alto.

El `gap-3` entre paneles se conserva: solo se ve a mitad del gesto, cuando el fondo del hero asoma entre los dos. La altura del hero la define el panel más alto, no una altura fija.

### D3. Un solo `h1`, oculto en el rango móvil

El `h1` sigue siendo el título configurado en el panel y vive en la columna izquierda del hero. Por debajo de `lg` sus hermanos (insignia, subtítulo, acciones, aviso de moneda) se ocultan, pero el `h1` se queda con `sr-only lg:not-sr-only`. El carrusel es un hermano más del grid y los títulos de panel son `h2` con `aria-label="n de 2"`.

Alternativa descartada: un `h1` dentro de cada variante produce dos encabezados principales en el HTML; un `h1` solo en escritorio deja la portada móvil sin encabezado.

### D4. La barra es el reloj

El módulo `hero-carousel.js` no usa `setInterval`. La animación de la barra activa, creada con la Web Animations API, es la que marca el tiempo: `element.animate([{ transform: 'scaleX(0)' }, { transform: 'scaleX(1)' }], { duration: 10000, easing: 'linear', fill: 'forwards' })`. Cuando la animación termina, avanza el panel; así la barra y el cambio nunca se desincronizan.

Estado del módulo:

- `reduced` y `desktop`, desde `matchMedia`; `suspended` (conjunto con `hover`, `focus`, `hidden`, `offscreen`); `held` (puntero apoyado); `active` (índice del panel).
- `startBar(index)`: cancela la animación anterior, deja llenas las barras anteriores, vacías las siguientes y anima la del índice desde cero.
- `pause()` congela la animación activa; `resume()` la continúa desde la fracción alcanzada.
- Si no existe `[data-hero-carousel]`, el módulo sale sin hacer nada y las barras quedan neutras.

Reglas de transición:

- **Avance**: al resolverse la animación, calcula el siguiente panel, hace scroll y, cuando el destino se asienta, llama a `startBar(siguiente)`. El `finished` cancelado se captura para no dejar una promesa rechazada.
- **Pausa sostenida**: `pointerdown` sobre el track marca `held` y pausa; `pointerup` y `pointercancel` (escuchados en `window`) sueltan. Si el panel no cambió, reanuda; si cambió, espera el asentamiento y arranca la barra nueva desde cero.
- **Deslizamiento**: durante el arrastre la barra queda congelada; no se repinta con cada `scroll`. Al asentarse, se calcula el panel más cercano y, si difiere de `active`, se reinicia la barra; si es el mismo, se reanuda.
- **Asentamiento**: `scrollend` cuando el navegador lo ofrece y un temporizador corto de respaldo (~150 ms tras el último `scroll`) cuando no.
- **Suspensión temporal**: hover de ratón (`pointerenter`/`pointerleave` con `pointerType === 'mouse'`), `focusin`/`focusout` cuando el foco entra o sale de una acción del track, `visibilitychange` oculto/visible e `IntersectionObserver` con umbral 0.25 cuando el hero sale del viewport. Al cesar todas y no estar `held`, se reanuda.
- **Movimiento reducido**: no se crea ninguna animación y las barras quedan neutras; `matchMedia(...).addEventListener('change')` cancela o arranca sin recargar. El cambio a escritorio detiene el avance y oculta el carrusel por CSS.
- **Índice activo**: el automático lo lleva el módulo; el manual se deriva del panel más cercano a la izquierda del track. La barra no se recalcula desde `scrollLeft` en cada frame, solo al asentarse.

No usa `wheel` (el hover ya cubre el ratón) ni `scrollIntoView` (arrastraría la página en vertical). Los paneles llevan `select-none` para que el gesto sostenido no seleccione la introducción.

### D5. El marcado nace neutro y sin botón

El carrusel no incluye ningún botón de pausa. En la parte superior, fuera del track, hay un contenedor absoluto `aria-hidden="true"` y `pointer-events-none` con dos pistas finas; dentro de cada pista, un `<span data-hero-carousel-bar>` con `origin-left scale-x-0` que el controlador anima. Las pistas se ven siempre, así que sin JavaScript queda una señal de continuidad honesta: dos segmentos vacíos, sin afirmar cuál está activo.

El panel conserva sus datos (`data-hero-carousel-panel`, `aria-label="n de 2"`), su `h2`, la introducción y la acción `btn-light` centrada; la alternativa sin WhatsApp usa el mismo estilo. El `pt-10` del panel reserva el espacio de las barras y el `pb-10` el del fundido.

### D6. Copy duplicada, con prueba que detecta desviaciones

Los textos de Catálogo y Tienda se escriben en `home.blade.php`. Para que no se separen de los heroes originales, una prueba de `HomePageTest` comprueba que la introducción del panel aparece también en `/catalogo` y `/tienda`.

Alternativas: mover las introducciones a `lang/es/` toca tres vistas y mezcla contenido con i18n que el sitio no usa; un componente compartido para un párrafo es sobreingeniería.

### D7. Fundido de 2 rem en móvil y 6 rem en escritorio

La capa `.page-hero--home::after` conserva los 6 rem en escritorio, donde el `lg:py-24` le deja sitio. Por debajo de `lg` se sobrescribe `--seam-fade` a 2 rem sobre `.page-hero--home`, y el panel reserva `pb-10` (2,5 rem): el CTA queda unos 8 px por encima del fundido y el hero se ahorra 64 px frente al fundido actual. El fundido queda así dentro del hero, sobre el padding inferior del panel, sin tapar contenido.

Las barras van absolutas arriba (`top-4`, `px-5`), sobre el `pt-10` del panel; no suman altura al hero y el panel ocupa todo su espacio.

### D8. Barras pasivas derivadas del índice

Las barras son `<span>` decorativos dentro de un contenedor `aria-hidden`: sin `role`, sin `tabindex` y sin manejadores de clic, así que no añaden nada al orden de tabulación ni al árbol de accesibilidad. Su estado es puramente por índice: anteriores llenas, activa creciendo, siguientes vacías; al volver al primer panel, todas las posteriores quedan vacías y la primera arranca de cero.

El relleno usa `transform: scaleX` con `transform-origin: left` sobre una pista con `overflow: hidden`, en lugar de animar `width`: no provoca recálculo de layout y el redondeo queda limpio. Sin JavaScript o con movimiento reducido, todas las barras quedan en `scaleX(0)`.

Alternativas descartadas: puntos (señalan posición pero no tiempo y fue la iteración anterior), barras clicables (habrían sido navegación, justo lo que se descartó) y contador «1 de 2» (necesita JavaScript para no mentir y duplica el `aria-label="n de 2"` que ya llevan los paneles).

## Risks / Trade-offs

- **[Contenido duplicado en el HTML]** → Aceptable: son dos párrafos y dos enlaces; la variante oculta usa `display: none`, no `visibility`, y las imágenes no se duplican.
- **[La copy de portada se desincroniza de Catálogo/Tienda]** → Prueba de igualdad de textos en `HomePageTest`.
- **[Sin botón de pausa, WCAG 2.2.2 queda en zona gris]** → La pausa se consigue con hover, foco en una acción, gesto sostenido y `reduce`; se acepta el riesgo y se revisa si una auditoría exige un control visible.
- **[El gesto sostenido no se descubre]** → Las barras y el patrón de historia lo hacen reconocible; el hover y el foco siguen pausando sin gesto.
- **[El autoplay de 10 s interrumpe la lectura]** → 10 s para dos frases, barra visible con el tiempo restante y pausa sostenida a mano.
- **[Mantener pulsado selecciona el texto]** → `select-none` en los paneles.
- **[`scrollend` no está en navegadores antiguos]** → Respaldo con temporizador corto tras el último `scroll`.
- **[`IntersectionObserver` no disponible]** → Sin pausa al salir del viewport; el resto del comportamiento no depende de él.
- **[El fundido tapa el CTA]** → 2 rem de fundido y `pb-10` en el panel; se verifica a 360, 768 y 1024 px.
- **[Paneles sin tarjeta pierden contraste]** → El texto ya vive sobre el gradiente del hero y el CTA es blanco; se revisa a 360 y 768 px.
- **[La regla global de movimiento reducido no afecta a WAAPI]** → El módulo no crea animaciones cuando `reduce` está activo; no depende del CSS.
- **[Añadir el primer JS propio del sitio]** → Un módulo de ~100 líneas sin dependencias, cargado desde el bundle existente y con salida temprana.

## Migration Plan

Sin migración de datos ni cambios de rutas. Despliegue manual habitual en cPanel: `npm run build`, subir `public/build`, la vista y el módulo JS; rollback revirtiendo el change y reconstruyendo assets.

## Open Questions

Ninguna pendiente que afecte al alcance, al enfoque o al desglose de tareas. El intervalo queda fijado en 10 s y no hay control visible de pausa.
