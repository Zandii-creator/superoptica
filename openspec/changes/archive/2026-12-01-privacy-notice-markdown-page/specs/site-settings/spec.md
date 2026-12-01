# Spec Delta

## MODIFIED Requirements

### Requirement: Textos legales y avisos
El sitio SHALL mostrar el aviso de precios referenciales y el aviso de privacidad, y ambos SHALL ser editables desde el panel. El aviso de privacidad SHALL poder redactarse en Markdown y SHALL renderizarse como HTML saneado en su página dedicada.

#### Scenario: Aviso de precios
- **WHEN** el visitante consulta un precio
- **THEN** encuentra el aviso de que el precio es referencial y está en moneda nacional

#### Scenario: Aviso de privacidad en Markdown
- **WHEN** el administrador guarda un aviso de privacidad con formato Markdown
- **THEN** la página dedicada muestra el contenido renderizado como HTML saneado

## ADDED Requirements

### Requirement: Página dedicada del aviso de privacidad
El sitio SHALL ofrecer una página pública dedicada para consultar el aviso de privacidad completo cuando esté configurado, accesible desde el pie de página.

#### Scenario: Consulta del aviso completo
- **WHEN** el visitante pulsa el enlace de aviso de privacidad en el pie de página
- **THEN** se abre la página dedicada y se muestra el aviso completo renderizado

#### Scenario: Aviso no configurado
- **WHEN** no hay aviso de privacidad configurado
- **THEN** no se muestra el enlace ni la página de aviso dedicada