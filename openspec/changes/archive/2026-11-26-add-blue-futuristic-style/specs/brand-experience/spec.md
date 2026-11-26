# Spec Delta

## MODIFIED Requirements

### Requirement: Paleta blanco y azul

El sitio SHALL usar azul profundo como color dominante en el header, la portada, las cabeceras de página y las bandas intermedias; SHALL usar blanco o azul de niebla como fondo de todo texto de lectura; y SHALL mantener el pie de página en tono claro. El azul profundo SHALL seguir siendo el color del texto principal sobre las superficies claras.

#### Scenario: Contraste de acciones

- **WHEN** el visitante lee un botón o enlace azul sobre fondo blanco
- **THEN** el contraste cumple el mínimo de accesibilidad definido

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

## ADDED Requirements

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
