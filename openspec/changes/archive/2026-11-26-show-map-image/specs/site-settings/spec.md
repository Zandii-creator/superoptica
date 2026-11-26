# Spec Delta

## MODIFIED Requirements

### Requirement: Configuración editable del sitio

El panel SHALL permitir editar la identidad (nombre, eslogan, favicon), la ubicación, los horarios, los canales de contacto, las redes sociales, el enlace del mapa, la imagen de referencia del mapa, la moneda y los textos de la página de inicio.

#### Scenario: Edición de un ajuste

- **WHEN** el administrador modifica el eslogan
- **THEN** el cambio se guarda y queda disponible para el sitio público

#### Scenario: Edición de la imagen de referencia

- **WHEN** el administrador sube o reemplaza la imagen de referencia del mapa
- **THEN** el cambio se guarda y la página de tienda y contacto (`/tienda`) muestra la imagen nueva en la siguiente carga
