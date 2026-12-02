# store-contact Specification

## Purpose
Reúne la información de la tienda física y los canales de contacto para que el visitante pueda visitar el local o iniciar una conversación con el negocio sin fricción.

## Requirements

### Requirement: Información de la tienda física
El sitio SHALL mostrar la dirección completa —calle, entre calles, ciudad y país— junto con una referencia visual de la ubicación.

#### Scenario: Visitante busca la tienda
- **WHEN** el visitante llega al bloque de tienda
- **THEN** ve la dirección completa con la referencia entre calles

### Requirement: Horarios de atención
El sitio SHALL mostrar el horario de cada día de la semana y SHALL indicar los días sin servicio como cerrados.

#### Scenario: Consulta de horarios
- **WHEN** el visitante revisa los horarios
- **THEN** ve el horario de cada día y los días cerrados

### Requirement: Mapa sin carga pesada

El sitio SHALL mostrar una referencia de mapa —la imagen configurada en el panel cuando exista o un dibujo estático en su defecto— y un enlace para abrir la ubicación en un servicio externo, y SHALL NOT cargar mapas de terceros durante la carga inicial de la página.

#### Scenario: Apertura del mapa

- **WHEN** el visitante pulsa «Abrir en el mapa»
- **THEN** se abre la ubicación en el servicio externo configurado

#### Scenario: Carga de la página

- **WHEN** la página de tienda y contacto (`/tienda`) se carga
- **THEN** no se realizan solicitudes a servicios de mapas de terceros

#### Scenario: Imagen de referencia configurada

- **WHEN** el negocio sube una imagen de referencia del mapa y el visitante abre la página de tienda y contacto (`/tienda`)
- **THEN** el bloque de referencia de ubicación muestra esa imagen servida como archivo del propio sitio

#### Scenario: Referencia sin archivo en el disco

- **WHEN** no hay imagen configurada o la ruta guardada no corresponde a un archivo existente en el disco público
- **THEN** se muestra el dibujo estático de referencia y no una imagen rota

### Requirement: Canales de contacto
El sitio SHALL ofrecer WhatsApp, teléfono fijo y Telegram como canales, cada uno con un enlace accionable que abra la aplicación o el marcador correspondiente. En el bloque «Contacto» del footer, cada canal visible SHALL identificarse con un ícono propio junto a su texto, decorativo para tecnologías de asistencia y con el mismo color que el enlace.

#### Scenario: Llamada telefónica
- **WHEN** el visitante pulsa el teléfono fijo
- **THEN** el dispositivo inicia una llamada a ese número

#### Scenario: Contacto por Telegram
- **WHEN** el visitante pulsa Telegram
- **THEN** se abre la conversación con el usuario configurado

#### Scenario: Íconos en el bloque de contacto del footer
- **WHEN** el visitante revisa el bloque «Contacto» del footer
- **THEN** cada canal visible —WhatsApp, teléfono, Telegram, Instagram y Facebook— muestra su ícono correspondiente junto al texto del enlace

#### Scenario: Canal no configurado
- **WHEN** un canal de contacto o una red social no está configurado
- **THEN** su fila y su ícono no aparecen en el bloque «Contacto»

#### Scenario: Red social sin glifo específico
- **WHEN** el negocio configura una red social que no tiene glifo propio
- **THEN** el enlace se muestra con un ícono genérico de enlace y sigue siendo accionable

#### Scenario: Color heredado del enlace
- **WHEN** el visitante ve un canal en el bloque «Contacto»
- **THEN** el ícono usa el mismo color que el texto del enlace y no introduce colores ajenos a la paleta blanco y azul

#### Scenario: Ícono decorativo para lectores de pantalla
- **WHEN** un lector de pantalla recorre el bloque «Contacto»
- **THEN** no anuncia el ícono como contenido y el nombre accesible del enlace sigue siendo su texto

#### Scenario: Ajuste en pantalla de 360 píxeles
- **WHEN** el visitante abre el sitio en una pantalla de 360 píxeles de ancho
- **THEN** el ícono no provoca desplazamiento horizontal y el texto del canal se mantiene legible

### Requirement: Botón flotante de WhatsApp
El sitio SHALL mostrar un botón flotante de WhatsApp en todas las páginas públicas, con etiqueta accesible, y SHALL NOT cubrir contenido interactivo en pantallas pequeñas.

#### Scenario: Botón visible en móvil
- **WHEN** el visitante navega desde un teléfono
- **THEN** el botón flotante permanece accesible sin tapar acciones principales

#### Scenario: Navegación por teclado
- **WHEN** el visitante navega con teclado
- **THEN** puede enfocar y activar el botón flotante

### Requirement: Mensajes de WhatsApp con contexto
Las acciones de WhatsApp SHALL incluir un mensaje precargado que identifique el producto o servicio consultado.

#### Scenario: Consulta con contexto
- **WHEN** el visitante inicia una conversación desde una ficha o servicio
- **THEN** el mensaje inicial indica qué producto o servicio le interesa

### Requirement: Datos de contacto vigentes
El sitio SHALL mostrar los datos de contacto y la ubicación configurados en el panel, sin requerir despliegue para actualizarlos.

#### Scenario: Cambio de número
- **WHEN** el negocio actualiza el número de WhatsApp en el panel
- **THEN** las acciones de WhatsApp del sitio usan el número nuevo
