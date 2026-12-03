# Tasks

## 1. Pruebas del carrusel (primero, en rojo)

- [x] 1.1 Ampliar `tests/Feature/HomePageTest.php` con un caso que exija el panel de catálogo en la portada (título `Catálogo`, introducción del hero de catálogo y enlace a `route('catalog.index')`) y verificar que falla con `& $php artisan test --filter=HomePageTest`
- [x] 1.2 Añadir el caso del panel de tienda con número de WhatsApp configurado (título `Visítanos en Ciego de Ávila`, introducción del hero de tienda y enlace de WhatsApp) y verificar que falla por falta de marcado
- [x] 1.3 Añadir el caso sin `whatsapp_number`, que exige `Ver horarios y cómo llegar` hacia `route('store.index')`, y verificar que falla
- [x] 1.4 Añadir el caso de deriva de copy que compare las introducciones del carrusel con las que muestran `/catalogo` y `/tienda`, y verificar que falla mientras la portada no las incluya
- [x] 1.5 Sustituir el caso del botón de pausa por uno que exija la ausencia de `Pausar carrusel`, `Reanudar carrusel` y `aria-pressed` en el hero de la portada, y verificar que falla con el marcado actual
- [x] 1.6 Sustituir el caso de los puntos por uno que exija dos barras `[data-hero-carousel-bar]` dentro de un contenedor `aria-hidden="true"` y sin `role` ni `tabindex`, y verificar que falla
- [x] 1.7 Añadir el caso de los paneles a sangre: sin clases de borde, fondo o esquinas en el panel, y CTA con `btn-light` centrado, y verificar que falla con el marcado actual

## 2. Marcado del hero móvil

- [x] 2.1 Reestructurar el hero de `resources/views/home.blade.php` en dos variantes (`hidden lg:block` para escritorio y `lg:hidden` para el carrusel) sin alterar el bloque de escritorio, y verificar que `HomePageTest` sigue pasando los casos existentes
- [x] 2.2 Dejar el `h1` del título configurado como único encabezado, con `sr-only lg:not-sr-only`, y verificar que la portada renderiza un solo `h1` en el HTML
- [x] 2.3 Quitar el botón de pausa y los puntos del marcado, y renderizar las dos barras pasivas absolutas en la parte superior del carrusel, fuera del track
- [x] 2.4 Convertir los paneles en columnas `flex` transparentes con `select-none`, texto a la izquierda, acción `btn-light` centrada y anclada con `mt-auto`, incluida la alternativa sin WhatsApp
- [x] 2.5 Verificar que las tareas 1.1 a 1.7 pasan con `& $php artisan test --filter=HomePageTest`

## 3. Estilos, a sangre y navegación táctil

- [x] 3.1 Aplicar el contenedor `scroll-snap` y los paneles `snap-center basis-full` con Tailwind, y verificar en el navegador a 360 y 768 px que se desliza sin desplazamiento horizontal de página
- [x] 3.2 Quitar el padding exterior del contenedor del hero por debajo de `lg` (`px-0 pb-0 pt-0`, recuperado en `lg:px-6 lg:py-24`) y dar al panel su aire interno (`px-5 pt-10 pb-10`)
- [x] 3.3 Sustituir los estilos de los puntos por los de las barras (pista fina, relleno `scaleX` con origen a la izquierda) y verificar a 360 y 768 px que no invaden el título ni capturan el toque
- [x] 3.4 Bajar `--seam-fade` a 2 rem solo por debajo de `lg` y verificar a 360 y 768 px que el fundido no tapa la acción y que en escritorio siguen los 6 rem
- [x] 3.5 Comprobar el orden de tabulación del carrusel (ambas acciones alcanzables, las barras fuera del tabulador y sin trampa de foco) y confirmarlo con teclado en el navegador

## 4. Controlador de autoplay

- [x] 4.1 Reescribir `resources/js/hero-carousel.js` para que la animación de la barra activa (Web Animations API, 10 s, `linear`) sea el reloj y su `finished` avance al siguiente panel en bucle; verificar `npm run build` sin errores
- [x] 4.2 Sincronizar las barras por índice (anteriores llenas, activa creciendo, siguientes vacías, reinicio al volver al primero) y verificar a 360 px que barra y panel nunca se desincronizan
- [x] 4.3 Implementar la pausa por gesto sostenido: `pointerdown` congela la animación, `pointerup`/`pointercancel` la reanuda desde la fracción alcanzada, y un deslizamiento reinicia la barra del panel de destino al asentarse
- [x] 4.4 Suspender el avance con hover de ratón, foco en una acción del panel, `visibilitychange` oculto e `IntersectionObserver` cuando el hero sale del viewport, reanudando al cesar la condición
- [x] 4.5 Desactivar el avance y dejar las barras neutras con `prefers-reduced-motion: reduce` y sin JavaScript, y reaccionar a cambios en caliente de la preferencia y del corte de escritorio
- [x] 4.6 Confirmar en el navegador a 360 px el avance en bucle cada 10 s, la pausa al mantener pulsado, la reanudación al soltar, la suspensión al enfocar una acción y la ausencia de control de pausa

## 5. Verificación final

- [x] 5.1 Ejecutar la suite completa con `& $php artisan test` y confirmar que pasa al 100 %
- [x] 5.2 Ejecutar `& $php vendor/bin/pint --test` y `npm run build` sin errores, y revisar la portada a 360, 768 y 1024 px con el hero de escritorio intacto

## Workflow follow-up

- Archivar el cambio cuando la revisión del proyecto lo indique y documentar el resultado de las pruebas.
