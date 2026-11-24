# Tasks

## 1. Superficies claras suaves y zonas de producto

- [ ] 1.1 Escribir primero las pruebas que exigen `--color-surface` y `--color-mist` distintos de blanco puro, un token `--color-photo` igual a `#ffffff`, y que las zonas de producto usen ese token (tarjeta, galería principal y miniaturas), y ampliar `ColorContrastTest` con navy sobre surface/mist, slate-600 sobre surface/mist y marca sobre surface (verificación: las pruebas fallan antes del cambio)
- [ ] 1.2 Definir los tokens nuevos y ajustar `surface`/`mist` en `resources/css/app.css` hasta que las pruebas de 1.1 pasen (verificación: `php artisan test --filter=ColorContrastTest` y las pruebas de superficie en verde)
- [ ] 1.3 Sustituir el blanco literal por `bg-photo` en `components/product-card.blade.php` y en las dos superficies de `livewire/product-gallery.blade.php`, dejando intactos los detalles pequeños en blanco (verificación: prueba de 1.1 en verde y revisión de que botones, foco y chips no cambiaron)

## 2. Continuidad entre el hero y la banda de servicios

- [ ] 2.1 Escribir primero `BandContinuityTest`: la sección de servicios del Home usa la clase `band`, no lleva `border-y`, no contiene capas `fx-*`; el CSS define `--color-band` y `--seam-fade`, el modificador `page-hero--home` con su fundido, y se ajusta `AmbientEffectsTest` para exigir que la banda quede fuera de las capas ambientales (verificación: la prueba falla antes del cambio)
- [ ] 2.2 Implementar en `app.css` el bloque `/* Unión temporal hero-banda */` (tono de banda, fundido inferior del hero, radial tenue y ausencia de efectos) y aplicar `page-hero--home` y `frame band` en `home.blade.php` hasta que 2.1 pase (verificación: prueba en verde y `npm run build` sin errores)
- [ ] 2.3 Revisar en el navegador a 1280 px y 360 px, con y sin `prefers-reduced-motion`, que la unión no dibuja costura, que la banda se percibe más profunda y que el caso con productos destacados entre ambos bloques sigue viéndose correcto (verificación: captura o nota de las cuatro comprobaciones)

## 3. Integración, contraste y registro

- [ ] 3.1 Ejecutar la suite completa, el formato y la compilación y dejarlos limpios (verificación: `php artisan test` en verde, `php vendor/bin/pint --test` sin diferencias y `npm run build` correcto)
- [ ] 3.2 Ejecutar Lighthouse en `/`, `/catalogo`, `/servicios` y `/tienda` y medir el peso de la home (verificación: accesibilidad, buenas prácticas y SEO en 100; portada por debajo de 500 KB)
- [ ] 3.3 Comprobar a 360 px que no hay desplazamiento horizontal ni texto cortado en las cuatro páginas públicas (verificación: `scrollWidth` igual al ancho del viewport en `/`, `/catalogo`, `/servicios`, `/tienda` y ficha)
- [ ] 3.4 Actualizar `docs/verificacion.md` con la fecha, los tokens finales, la tabla de Lighthouse, el peso y la nota de reversión (verificación: documento con la nueva sección y los resultados de 3.1 a 3.3)

## Workflow follow-up

- Presentar la demo local al jefe y esperar su aprobación; no desplegar mientras no la dé.
- Tras la aprobación, publicar con el flujo manual de `docs/despliegue.md` y archivar el cambio.
- Cuando llegue la imagen final del hero, poner `--seam-fade: 0` y retirar `.band` si se quiere volver al tratamiento anterior.
