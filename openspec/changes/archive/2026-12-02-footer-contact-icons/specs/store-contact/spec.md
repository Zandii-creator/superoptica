# Spec Delta

## MODIFIED Requirements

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
