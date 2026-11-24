# Tasks

## 1. Base visual: tokens, contraste y capas

- [x] 1.1 Escribir primero la prueba que exige los tokens `--color-abyss`, `--color-surface`, `--color-mist`, `--color-line`, `--color-azure`, `--color-sky`, `--color-focus-light` y las variables de intensidad `--fx-opacity`, `--fx-dust-opacity`, `--fx-blur` en `resources/css/app.css`, conservando los tokens actuales (verificación: la prueba falla antes del cambio)
- [x] 1.2 Definir los tokens y las variables de intensidad en `app.css` hasta que la prueba 1.1 pase (verificación: `php artisan test --filter=VisualIdentityTest` en verde)
- [x] 1.3 Escribir primero la prueba de contraste que calcula la luminancia de los pares texto/fondo declarados —blanco sobre `--color-abyss`, navy sobre `--color-mist`, `--color-sky` sobre `--color-abyss`— y exige el mínimo AA (verificación: la prueba falla con la paleta incompleta)
- [x] 1.4 Ajustar la paleta hasta que la prueba 1.3 pase y documentar los pares aprobados en un comentario del propio test (verificación: prueba de contraste en verde)
- [x] 1.5 Añadir la prueba que exige el bloque `@media (prefers-reduced-motion: reduce)` neutralizando animaciones y transiciones ambientales (verificación: la prueba falla antes de escribir el bloque)
- [x] 1.6 Implementar el bloque de movimiento reducido y las clases de intención `.frame`, `.page-hero`, `.surface`, `.hairline` en la capa de componentes, hasta que 1.5 pase y `npm run build` compile sin errores (verificación: prueba en verde y build correcto)

## 2. Header, pie y cabeceras interiores

- [x] 2.1 Escribir primero la prueba estructural que exige: header con rol de marco sin JavaScript, pie en tono claro, `.page-hero` presente en `/catalogo`, `/servicios`, `/tienda` y en la ficha de producto, y capas decorativas con `aria-hidden="true"` (verificación: la prueba falla con las vistas actuales)
- [x] 2.2 Aplicar el header azul permanente, la navegación con contraste sobre azul y el foco claro, hasta que la parte del header de 2.1 pase (verificación: prueba en verde y `php artisan test --filter=VisualIdentityTest`)
- [x] 2.3 Convertir el pie a tono claro con `hairline` superior y texto navy/slate, hasta que la parte del pie de 2.1 pase (verificación: prueba en verde)
- [x] 2.4 Implementar `.page-hero` con migaja de pan, título e introducción en catálogo, servicios, tienda y ficha de producto, hasta que 2.1 pase completo (verificación: prueba en verde y revisión a 360 px sin desbordamiento horizontal)

## 3. Efectos ambientales

- [x] 3.1 Escribir primero la prueba que prohíbe `<canvas>`, exige que las capas `fx-aurora`, `fx-orbs` y `fx-dust` sean `aria-hidden` y `pointer-events-none`, y comprueba que las reglas de movimiento reducido cubren esas tres clases (verificación: la prueba falla antes de crear las capas)
- [x] 3.2 Implementar `fx-aurora` (gradientes estáticos en capas) y los separadores `hairline` de las bandas, hasta que su parte de 3.1 pase (verificación: prueba en verde y build correcto)
- [x] 3.3 Implementar `fx-orbs` y `fx-dust` con la perilla de intensidad (`--fx-opacity`, `--fx-dust-opacity`, `--fx-blur`), animaciones de 20 s o más y reducción a un orbe sin polvo por debajo de 640 px, hasta que 3.1 pase completo (verificación: prueba en verde, `npm run build` y revisión de que no hay desbordamiento a 360 px)
- [x] 3.4 Comprobar en el navegador con `prefers-reduced-motion: reduce` simulado que la página queda quieta y el contenido sigue completo (verificación: captura o nota de la comprobación)

## 4. Portada y componentes de contenido

- [x] 4.1 Escribir primero la prueba que exige el sello “20 20” con anillo o texto de gradiente y color de respaldo sólido, y que las tarjetas de producto, precios y controles usen superficie clara sin clases de efecto (verificación: la prueba falla con las vistas actuales)
- [x] 4.2 Rediseñar la portada: hero azul con aurora, orbes y polvo, sello protagonista, titular con acento en gradiente y llamadas a la acción por rol, hasta que la parte del sello de 4.1 pase (verificación: prueba en verde y revisión visual de la portada)
- [x] 4.3 Aplicar los roles de superficie y botón en tarjetas de producto, ficha, servicios y tienda, hasta que 4.1 pase completo (verificación: prueba en verde y `php artisan test` sin regresiones)
- [x] 4.4 Ajustar la intensidad de los efectos con la perilla única tras revisar la portada y la cabecera de catálogo (verificación: decisión anotada y valores finales en `app.css`)

## 5. Verificación de integración y demo

- [x] 5.1 Ejecutar la suite completa y el formato y dejarlos limpios (verificación: `php artisan test` con todas las pruebas en verde y `php vendor/bin/pint --test` sin diferencias)
- [x] 5.2 Ejecutar Lighthouse sobre `/`, `/catalogo`, `/servicios` y `/tienda` y medir el peso de la portada (verificación: accesibilidad, buenas prácticas y SEO en 100 y portada por debajo de 500 KB)
- [x] 5.3 Revisar teclado, 360 px, navegador sin JavaScript y movimiento reducido en las cuatro páginas públicas (verificación: lista de comprobaciones firmada en la nota de demo)
- [x] 5.4 Actualizar `docs/verificacion.md` con los resultados de la prueba y las capturas de la demo local (verificación: documento con fecha, tabla de Lighthouse y peso final)

## Workflow follow-up

- Presentar la demo local al jefe y esperar su aprobación; no desplegar mientras no la dé.
- Tras la aprobación, publicar con el flujo manual de `docs/despliegue.md` y luego archivar el cambio.
