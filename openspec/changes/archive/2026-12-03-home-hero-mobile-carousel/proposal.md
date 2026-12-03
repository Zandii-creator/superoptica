# Proposal

## Why

En móvil y tablet el hero de la portada muestra el título y el subtítulo configurados, el sello y dos llamadas a la acción que apuntan a la misma pareja de destinos, pero ocupa una altura considerable antes de que el visitante vea cualquier contenido útil. Convertirlo en un carrusel de dos paneles permite mantener el discurso de marca y, a la vez, presentar por separado los dos caminos comerciales del sitio (catálogo y WhatsApp) con su propio mensaje, reduciendo la altura inicial.

La primera versión del carrusel añadía un botón de pausa y puntos de continuidad. Esta revisión lo acerca al comportamiento de una historia: paneles a sangre, barras de progreso y pausa por gesto, sin un control visible que compita con el contenido.

## What Changes

- Por debajo de `lg` (1024 px), el contenido del hero de la portada se sustituye por un carrusel de dos paneles; en escritorio el hero actual no cambia.
- Los paneles ocupan el ancho completo del hero y son transparentes: sin tarjeta, borde ni fondo propio. El contenedor del hero pierde el padding exterior en móvil y el panel aporta su propio aire interno.
- El texto de los paneles queda alineado a la izquierda; la llamada a la acción se centra y usa el estilo claro de `Ver el catálogo` en ambos paneles, incluida la alternativa sin WhatsApp.
- Panel 1: título `Catálogo`, la introducción que hoy usa el hero de la vista Catálogo y la llamada a la acción `Ver el catálogo` hacia `catalog.index`.
- Panel 2: título `Visítanos en Ciego de Ávila`, la introducción que hoy usa el hero de la vista Tienda y la llamada a la acción `Consultar por WhatsApp`; sin número configurado, el panel ofrece `Ver horarios y cómo llegar` hacia `store.index`.
- El carrusel muestra en su parte superior dos barras finas y pasivas: la barra del panel visible se llena durante los 10 segundos del avance, las anteriores quedan llenas y las siguientes vacías. No son botones, no reciben foco y sin JavaScript o con movimiento reducido quedan neutras.
- El carrusel avanza solo cada 10 segundos en bucle y suspende el avance mientras el puntero está sobre el panel, mientras el foco de teclado está en una acción del panel, cuando la pestaña queda oculta y cuando el hero sale del viewport; al cesar la condición, reanuda.
- No hay botón de pausa. Mantener pulsado sobre el panel congela la barra y el avance; al soltar, la cuenta continúa desde la fracción alcanzada. Un deslizamiento congela el avance durante el arrastre y, al asentarse en otro panel, la barra de ese panel empieza de cero.
- Con `prefers-reduced-motion: reduce` el avance automático no arranca y las barras quedan neutras; sin JavaScript el carrusel sigue siendo deslizable y ambos paneles son alcanzables.
- El `h1` de la portada se conserva como único encabezado principal y queda visualmente oculto en móvil y tablet; los títulos de los paneles son `h2`.
- El fundido de unión con la banda inferior baja a 2 rem en móvil y tablet; en escritorio conserva los 6 rem actuales.

## Capabilities

### New Capabilities

Ninguna.

### Modified Capabilities

- `brand-experience`: el hero de portada en móvil y tablet pasa a un carrusel de dos paneles a sangre, con barras de progreso pasivas, avance de 10 segundos, pausa por gesto sostenido y suspensión por hover, foco, pestaña oculta o hero fuera del viewport; se extienden los escenarios de movimiento reducido, navegación sin JavaScript y accesibilidad a ese contenido en movimiento.

## Impact

- `resources/views/home.blade.php`: marcado del hero, paneles a sangre, barras y llamadas a la acción.
- `resources/css/app.css`: fundido de 2 rem en móvil y estilos de las barras.
- `resources/js/app.js` y `resources/js/hero-carousel.js`: controlador de progreso, pausa por gesto y suspensión.
- `tests/Feature/HomePageTest.php`: cobertura de los paneles, sus destinos, las barras pasivas y la ausencia de control de pausa.
- Sin cambios en rutas, base de datos, ajustes del panel ni en las vistas de Catálogo y Tienda.
