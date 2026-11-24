# Spec Delta

## MODIFIED Requirements

### Requirement: Paleta blanco y azul

El sitio SHALL usar tonos claros y suaves como fondo dominante, el azul como color de acento para acciones y detalles, y un azul profundo para el texto principal. Las superficies grandes SHALL NOT usar blanco puro; el blanco puro queda reservado para las zonas de producto. Todo el contenido SHALL mantener contraste suficiente.

#### Scenario: Contraste de acciones

- **WHEN** el visitante lee un botón o enlace azul sobre fondo claro
- **THEN** el contraste cumple el mínimo de accesibilidad definido

#### Scenario: Fondo de página suave

- **WHEN** el visitante abre una página pública
- **THEN** los fondos grandes usan un tono claro suave y las fotos de producto siguen sobre blanco puro

## ADDED Requirements

### Requirement: Continuidad entre secciones azules

Cuando dos secciones azules son contiguas, el sitio SHALL presentarlas como un mismo campo visual, sin línea de costura ni reinicio visible del degradado. La sección secundaria SHALL distinguirse por profundidad y por menor intensidad de efectos, conservando márgenes, distancias y tamaños de letra.

#### Scenario: Unión del hero con la banda

- **WHEN** el visitante abre la portada y el hero está seguido por la banda de servicios
- **THEN** la transición es un fundido suave y la banda se percibe como una continuación más profunda

#### Scenario: Distinción sin corte

- **WHEN** el visitante compara el hero y la banda de servicios
- **THEN** distingue dos secciones sin una línea ni un salto de color brusco
