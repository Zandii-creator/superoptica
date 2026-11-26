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
