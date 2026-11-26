# Spec Delta

## MODIFIED Requirements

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
