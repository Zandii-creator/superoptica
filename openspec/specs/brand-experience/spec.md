# brand-experience Specification

## Purpose
Define la identidad visual, el tono de voz y la calidad de experiencia del sitio para transmitir optimismo, transparencia, limpieza y futurismo en cada página.

## Requirements

### Requirement: Paleta blanco y azul
El sitio SHALL usar tonos claros y suaves como fondo dominante, el azul como color de acento para acciones y detalles, y un azul profundo para el texto principal. Las superficies grandes SHALL NOT usar blanco puro; el blanco puro queda reservado para las zonas de producto. Todo el contenido SHALL mantener contraste suficiente.

#### Scenario: Contraste de acciones
- **WHEN** el visitante lee un botón o enlace azul sobre fondo claro
- **THEN** el contraste cumple el mínimo de accesibilidad definido

#### Scenario: Fondo de página suave
- **WHEN** el visitante abre una página pública
- **THEN** los fondos grandes usan un tono claro suave y las fotos de producto siguen sobre blanco puro

#### Scenario: Contraste sobre azul profundo
- **WHEN** el visitante lee texto, íconos o botones sobre una superficie azul profundo
- **THEN** el contraste cumple el mínimo de accesibilidad definido y el foco visible se distingue del fondo

#### Scenario: Header azul permanente
- **WHEN** el visitante navega cualquier página del sitio
- **THEN** el header se muestra en azul de marca y no depende de JavaScript ni del desplazamiento

#### Scenario: Lectura sobre superficie clara
- **WHEN** el visitante lee un párrafo, un precio o una especificación técnica
- **THEN** el texto se apoya en blanco o azul de niebla y no sobre azul profundo

#### Scenario: Pie de página claro
- **WHEN** el visitante llega al final de cualquier página
- **THEN** el pie se muestra en tono claro con texto legible

### Requirement: Sello de marca «20 20»
El sitio SHALL incorporar el sello «20 20» como recurso gráfico de marca en la página de inicio y en el favicon, sin depender de un logotipo definitivo.

#### Scenario: Identidad en la home
- **WHEN** el visitante abre la página de inicio
- **THEN** el sello «20 20» aparece como elemento de identidad visible

### Requirement: Tono cubano
Los textos de interfaz SHALL estar en español cubano y SHALL usar «espejuelos», «monturas», «lentes de contacto» y «líquidos» como vocabulario principal.

#### Scenario: Texto de catálogo
- **WHEN** el visitante recorre el catálogo
- **THEN** los textos usan el vocabulario cubano definido

### Requirement: Moneda siempre identificada
Todo importe mostrado en el sitio SHALL identificar la moneda como CUP y SHALL NOT usar el símbolo «$» de forma ambigua.

#### Scenario: Precio en una tarjeta
- **WHEN** el visitante ve un precio
- **THEN** el importe incluye la unidad CUP

### Requirement: Experiencia móvil primero
El sitio SHALL ser usable desde pantallas de 360 píxeles de ancho, sin desplazamiento horizontal ni contenido cortado, y SHALL priorizar la navegación táctil.

#### Scenario: Navegación en pantalla pequeña
- **WHEN** el visitante abre el sitio en un teléfono de 360 píxeles
- **THEN** puede navegar y leer el contenido sin desplazamiento horizontal

### Requirement: Rendimiento en conexiones lentas
La carga inicial de la página de inicio SHALL mantenerse por debajo de 500 KB sin contar las imágenes diferidas, y las imágenes SHALL cargarse de forma diferida y en formato comprimido.

#### Scenario: Carga de la home
- **WHEN** el visitante abre la página de inicio en una conexión lenta
- **THEN** el contenido principal aparece sin esperar a todas las imágenes

### Requirement: Accesibilidad
El sitio SHALL cumplir un nivel de accesibilidad equivalente a WCAG 2.1 AA en contraste, navegación por teclado, foco visible, textos alternativos y etiquetas de formularios.

#### Scenario: Uso con teclado
- **WHEN** el visitante navega solo con teclado
- **THEN** puede recorrer enlaces, botones y formularios con foco visible

#### Scenario: Imagen de producto
- **WHEN** un lector de pantalla recorre una tarjeta de producto
- **THEN** la imagen tiene un texto alternativo descriptivo

### Requirement: Presencia en búsquedas locales
Cada página pública SHALL tener título y descripción propios, y el sitio SHALL exponer datos estructurados de negocio local y un mapa del sitio para motores de búsqueda.

#### Scenario: Búsqueda local
- **WHEN** alguien busca «espejuelos Ciego de Ávila»
- **THEN** el sitio puede aparecer con metadatos que indican la ubicación y el servicio

### Requirement: Efectos ambientales solo con CSS
El sitio SHALL animar los gradientes y las partículas con CSS, SHALL marcarlas como decorativas y SHALL detener toda animación cuando el visitante prefiere movimiento reducido.

#### Scenario: Movimiento reducido
- **WHEN** el visitante tiene activada la preferencia de movimiento reducido
- **THEN** la página se muestra sin animaciones ni transiciones ambientales y todo el contenido sigue disponible

#### Scenario: Navegación sin JavaScript
- **WHEN** el sitio se carga sin JavaScript o en una conexión lenta
- **THEN** los gradientes y las partículas se muestran de forma estable y no bloquean el contenido

#### Scenario: Capas decorativas
- **WHEN** un lector de pantalla recorre la página
- **THEN** los elementos de gradiente y partículas se ignoran y no aparecen en el orden de tabulación

### Requirement: Efectos concentrados en los marcos azules
El sitio SHALL limitar los gradientes animados y las partículas a las zonas azules de portada y cabeceras, y SHALL NOT aplicarlos al texto de lectura, a los precios ni a los controles de formulario.

#### Scenario: Zona de lectura sobria
- **WHEN** el visitante recorre la lista de productos o la ficha de un modelo
- **THEN** las tarjetas, los precios y los controles se muestran sin partículas ni movimiento de fondo

#### Scenario: Efectos por página
- **WHEN** el visitante abre la portada, el catálogo, los servicios o la tienda
- **THEN** los efectos ambientales aparecen solo en la cabecera azul de cada página y el resto permanece quieto

### Requirement: Continuidad entre secciones azules
Cuando dos secciones azules son contiguas, el sitio SHALL presentarlas como un mismo campo visual, sin línea de costura ni reinicio visible del degradado. La sección secundaria SHALL distinguirse por profundidad y por menor intensidad de efectos, conservando márgenes, distancias y tamaños de letra.

#### Scenario: Unión del hero con la banda
- **WHEN** el visitante abre la portada y el hero está seguido por la banda de servicios
- **THEN** la transición es un fundido suave y la banda se percibe como una continuación más profunda

#### Scenario: Distinción sin corte
- **WHEN** el visitante compara el hero y la banda de servicios
- **THEN** distingue dos secciones sin una línea ni un salto de color brusco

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
