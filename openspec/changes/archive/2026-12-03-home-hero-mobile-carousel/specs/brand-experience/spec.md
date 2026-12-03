# Spec Delta

## ADDED Requirements

### Requirement: Hero de portada en carrusel para pantallas pequeñas
Por debajo de 1024 px, la portada SHALL sustituir el contenido del hero por un carrusel de dos paneles deslizable, con un panel visible a la vez y sin flechas ni indicadores interactivos. Los paneles SHALL ocupar el ancho completo del hero, sin tarjeta, borde ni fondo propio, con el texto alineado a la izquierda y la acción centrada sobre fondo claro. En 1024 px o más el hero actual SHALL NOT cambiar.

#### Scenario: Panel de catálogo
- **WHEN** el visitante abre la portada en una pantalla de 360 px
- **THEN** ve el primer panel con el título `Catálogo`, la introducción del hero de la vista Catálogo y la acción `Ver el catálogo` que lleva a `catalog.index`

#### Scenario: Panel de tienda
- **WHEN** el visitante desliza al segundo panel
- **THEN** ve el título `Visítanos en Ciego de Ávila`, la introducción del hero de la vista Tienda y la acción `Consultar por WhatsApp`

#### Scenario: Tienda sin número de WhatsApp
- **WHEN** el sitio no tiene número de WhatsApp configurado
- **THEN** el segundo panel ofrece `Ver horarios y cómo llegar` hacia `store.index` en lugar de la acción de WhatsApp

#### Scenario: Paneles a sangre
- **WHEN** el visitante ve cualquiera de los dos paneles a 360 px
- **THEN** el panel ocupa todo el ancho del hero, sin tarjeta ni borde visible, el texto queda a la izquierda y la acción aparece centrada y con fondo claro

#### Scenario: Escritorio sin cambios
- **WHEN** el visitante abre la portada en 1024 px o más
- **THEN** ve el hero actual con su título y subtítulo configurados, sello y ambas acciones, y el carrusel no se muestra

### Requirement: Indicador de progreso con barras pasivas
El carrusel SHALL mostrar en su parte superior dos barras finas que indiquen cuántos paneles existen y el tiempo transcurrido en el visible. La barra del panel visible SHALL llenarse durante los 10 segundos del avance; las anteriores SHALL quedar llenas y las siguientes vacías. Las barras SHALL ser pasivas: sin clic, sin foco y fuera del árbol de accesibilidad; sin JavaScript o con movimiento reducido SHALL quedar neutras.

#### Scenario: Barras visibles y no interactivas
- **WHEN** el visitante abre la portada a 360 px
- **THEN** ve dos barras finas en la parte superior del carrusel y ninguna responde a clics ni recibe foco al tabular

#### Scenario: Barra del panel visible
- **WHEN** el carrusel avanza o el visitante desliza a otro panel
- **THEN** la barra anterior queda llena, la del panel visible empieza a llenarse y las siguientes quedan vacías

#### Scenario: Reinicio en el bucle
- **WHEN** el carrusel completa el segundo panel y vuelve al primero
- **THEN** la barra del primer panel vuelve a empezar vacía y las demás quedan vacías

#### Scenario: Barras sin JavaScript
- **WHEN** la portada se carga sin JavaScript
- **THEN** las dos barras aparecen neutras, sin relleno, y el carrusel sigue deslizable

### Requirement: Avance automático con pausa temporal
El carrusel SHALL avanzar automáticamente al siguiente panel cada 10 segundos, en bucle. El avance SHALL suspenderse mientras el puntero esté sobre el panel, mientras el foco de teclado esté en una acción del panel, cuando la pestaña quede oculta y cuando el hero salga del viewport, y SHALL reanudarse al cesar la condición. Tras un deslizamiento manual, el panel de destino SHALL comenzar su cuenta desde cero.

#### Scenario: Avance en bucle
- **WHEN** pasan 10 segundos sin interacción
- **THEN** el carrusel muestra el segundo panel y, tras otros 10 segundos, vuelve al primero

#### Scenario: Suspensión mientras se lee o se navega
- **WHEN** el puntero está sobre el panel o el foco está en una de sus acciones
- **THEN** el carrusel no cambia de panel hasta que el puntero salga o el foco se mueva, y entonces reanuda la cuenta

#### Scenario: Pestaña oculta
- **WHEN** el visitante cambia de pestaña y vuelve
- **THEN** el carrusel no avanzó mientras estaba oculto y retoma la cuenta al volver

#### Scenario: Hero fuera del viewport
- **WHEN** el visitante baja por la página hasta que el hero deja de verse
- **THEN** el avance se suspende y, al volver a la portada, retoma la cuenta

#### Scenario: Deslizamiento manual
- **WHEN** el visitante desliza a otro panel
- **THEN** el panel de destino inicia su cuenta de 10 segundos desde cero y su barra empieza vacía

### Requirement: Pausa por gesto sostenido
Mantener pulsado sobre el panel SHALL congelar la barra y el avance; al soltar, la cuenta SHALL continuar desde la fracción alcanzada. Un deslizamiento SHALL congelar el avance durante el arrastre y, al asentarse en otro panel, la barra de ese panel SHALL empezar de cero. El carrusel SHALL NOT ofrecer un control visible de pausa o reanudación.

#### Scenario: Pausa sostenida
- **WHEN** el visitante mantiene pulsado sobre el panel mientras la barra avanza
- **THEN** la barra se congela y el carrusel no cambia de panel

#### Scenario: Reanudación al soltar
- **WHEN** el visitante suelta tras una pausa sostenida sin cambiar de panel
- **THEN** la barra continúa desde la fracción alcanzada y el carrusel vuelve a avanzar al completarse

#### Scenario: Deslizamiento
- **WHEN** el visitante arrastra el panel y lo suelta en otro
- **THEN** el avance permanece congelado durante el arrastre y la barra del panel de destino empieza vacía al asentarse

#### Scenario: Sin control visible
- **WHEN** el visitante recorre el carrusel en 360 px
- **THEN** no aparece ningún botón de pausa ni de reanudación y la pausa solo se obtiene con el gesto sostenido, el hover, el foco o el movimiento reducido

### Requirement: Carrusel estable con movimiento reducido y sin JavaScript
Con la preferencia `prefers-reduced-motion: reduce`, el carrusel SHALL NOT iniciar el avance automático, SHALL dejar las barras neutras y SHALL conservar el deslizamiento manual. Si la preferencia cambia con la página abierta, el avance SHALL detenerse o reanudarse sin recargar. Sin JavaScript, ambos paneles SHALL seguir siendo alcanzables y las barras SHALL quedar neutras.

#### Scenario: Movimiento reducido al cargar
- **WHEN** el visitante tiene activada la preferencia de movimiento reducido
- **THEN** ningún panel cambia solo, las barras no se llenan y el contenido de ambos sigue disponible deslizando

#### Scenario: Preferencia activada en caliente
- **WHEN** el visitante activa el movimiento reducido con la página abierta
- **THEN** el avance se detiene y las barras quedan neutras sin recargar

#### Scenario: Preferencia desactivada en caliente
- **WHEN** el visitante desactiva el movimiento reducido con la página abierta
- **THEN** el avance vuelve a arrancar y la barra del panel visible retoma su cuenta

#### Scenario: Portada sin JavaScript
- **WHEN** el sitio se carga sin JavaScript
- **THEN** el visitante alcanza ambos paneles deslizando y no aparece ningún control de pausa sin función

#### Scenario: Encabezados del carrusel
- **WHEN** un lector de pantalla recorre la portada en móvil
- **THEN** encuentra un único `h1` del sitio y los títulos de los paneles como `h2`, cada panel anunciado como parte de dos
