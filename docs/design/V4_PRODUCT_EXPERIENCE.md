# Ardila Property V4 — experiencia de producto

Fecha: 2026-12-03 · Propuesta UTS `65-2026-273` · Rama `feature/product-experience-v4`.

V4 continúa la aplicación protegida en el commit local `ffddef1`. Conserva la dirección Editorial Private Brokerage / Obsidian y evoluciona la firma de producto a **Ardila Property — Real Estate Intelligence**. La marca SVG es una propuesta gráfica para el producto, pendiente de validación empresarial; no constituye identidad corporativa oficial.

Este documento registra diferencias frente a [V3](V3_REDESIGN_REPORT.md). Arquitectura y reglas siguen en [HANDOFF](../HANDOFF.md), [reglas de negocio](../REGLAS_NEGOCIO.md) e [integración IA](../INTEGRACION_IA.md).

Se aclaran dos inconsistencias documentales previas: arquitectura conserva referencias históricas a Laravel 12 frente al 13.45.0 instalado, y la matriz original aún mostraba todo pendiente. Las notas de continuidad y la sección de evidencia V4 de [trazabilidad](../MATRIZ_TRAZABILIDAD.md) distinguen planificación, implementación comprobada y aceptación pendiente.

Contenido: [cambios](#cambios-implementados), [decisiones](#decisiones-conservadas-y-alcance), [verificación](#verificación-y-aceptación) y [skills](#skills-consultadas-y-aplicación).

## Cambios implementados

| Área | Diferencia V4 y archivos principales |
|---|---|
| Identidad | Monograma A geométrico original, isotipo, firmas horizontales clara/oscura y favicon en `public/brand/`. Componente `components/ui/brand.blade.php` reutilizado en acceso, shell y errores. |
| Navegación | `layouts/app.blade.php`: sección activa con `aria-current`, etiquetas accesibles al colapsar, menú de perfil con acceso real a apariencia y salida, iniciales Unicode y marca en navegación móvil. Se conservan persistencia, permisos, drawer, Escape y foco existentes. |
| Autenticación y errores | `layouts/guest.blade.php`, recuperación y restablecimiento: identidad consistente y estados reales de envío. `layouts/error.blade.php` unifica 403, 404, 419 y 500; 419 explica que una sesión expirada no guardó cambios pendientes. No se muestran cuentas de demostración en acceso. |
| Usuarios | `users/index.blade.php`: alta en drawer derecho mediante `dialog` nativo; búsqueda y filtro de rol conectados al backend existente, conteo real y limpieza. Se mantiene analista por defecto y la protección del último administrador. |
| Property Intelligence | `properties/_form.blade.php`: comparación actualizada con cambios manuales; selección bloqueada durante confirmación y control de cambios intervenidos en descripción o campos. Si la confirmación ya fue registrada pero la pantalla cambió, se conservan los valores manuales y se explica que no se aplicó la respuesta. “Cerrar vista previa” describe la acción real; no se presenta como descarte persistido. |
| Ficha y comparables | `properties/show.blade.php`: unidad conservada tras validación, distancia cero visible, precisión de superficie a dos decimales y ambos estados históricos traducidos. |
| Reportes | `reports/index.blade.php`: accesos por categoría, filtros globales antes del resumen, explicación de fechas/estado, limpieza y tablas con regiones desplazables mediante teclado. El grid de métricas se adapta a 320 px sin forzar cuatro cifras anchas en móvil. Exportaciones y fórmulas CSV conservan su implementación. |
| Evaluación OE4 | `evaluations/index.blade.php` conserva título y protocolo tras error; admite protocolo multilínea con orientación metodológica. `evaluations/show.blade.php` expone notas existentes y explica las fórmulas, la actualización por código+método y los límites de comparación. |
| Integridad de evaluación | `EvaluationController.php`: registro y cierre coordinados bajo transacción y bloqueo de sesión. Una sesión completada rechaza nuevas mediciones o cambios; repetir su cierre no duplica el evento ni reemplaza su fecha. |
| Auditoría | `audit/index.blade.php`: ausencia de resultados para filtros se distingue de ausencia de eventos. El historial original permanece intacto. |
| Movimiento y tacto | `app.css`: entrada breve de autenticación, solo con movimiento permitido; drawer responsive y márgenes de desplazamiento para evitar que encabezados oculten el foco. No se añadieron dependencias. |

Las traducciones de presentación se mantienen en `lang/es.json` y `lang/en.json`. Los originales inmobiliarios y los valores internos del dominio no se traducen ni se reescriben.

## Decisiones conservadas y alcance

- Blade, Tailwind, Alpine, Chart.js, Lucide y Vite siguen como única implementación frontend. No se reconstruyó el backend ni se modificaron dependencias.
- La cartera activa y su ARV conservan `Property::activePortfolio()`. El ARV continúa siendo una estimación del analista y la diferencia frente al precio publicado no representa rentabilidad.
- Gemini conserva su integración real y sus seis atributos autorizados. No se añadieron confianza ni progreso ficticios, confirmación automática o datos financieros generados por IA. El guard de confirmación V4 protege además las ediciones locales durante la espera.
- La navegación de cinco secciones, protección de cambios sin guardar, resumen de errores, concurrencia, tablas comparativas, filtros, auditoría y temas de V3 se refinan, sin sustituirlos.
- Las métricas académicas utilizan las mediciones registradas de toda la sesión. El progreso de casos emparejados orienta al evaluador; no modifica silenciosamente la muestra de las fórmulas. Comparar conjuntos equivalentes sigue siendo parte del protocolo.
- Se añadió la vista de tarjetas como alternativa a la tabla, preservando filtros y ordenamiento. Kanban, búsqueda global, notificaciones, exportación académica nueva y preferencias ficticias permanecen fuera de alcance.
- Perfil y dashboard conservan los flujos consolidados en V3; el shell y la marca compartida los actualizan sin inventar alertas, tendencias ni tareas de atención.

## Verificación y aceptación

La línea base recuperada aprobó 62 pruebas y 1.740 aserciones. Los resultados finales V4, sus condiciones y las comprobaciones de navegador se registran únicamente en [V4_TEST_REPORT](../testing/V4_TEST_REPORT.md), para evitar duplicar cifras susceptibles de cambiar. Las nuevas regresiones se encuentran en `AcademicEvaluationTest.php`, `ComparableAndReportTest.php` y `tests/browser-v4*.mjs`.

Las capturas V3 se conservan. Las evidencias V4 se organizan en [desktop](../evidence/v4/desktop/), [mobile](../evidence/v4/mobile/), [tablet](../evidence/v4/tablet/), [dark](../evidence/v4/dark/) e [interactions](../evidence/v4/interactions/). Una captura muestra un estado; no reemplaza una prueba funcional.

Consultar [accesibilidad](../testing/V4_ACCESSIBILITY_REPORT.md), [rendimiento](../testing/V4_PERFORMANCE_REPORT.md) y [checklist de versión](../V4_RELEASE_CHECKLIST.md) para las verificaciones ejecutadas y sus límites. La implementación local no equivale a aceptación comercial, exactitud académica demostrada ni preparación para producción. No se publicó el sistema ni se realizaron pruebas masivas facturables contra Gemini.

## Skills consultadas y aplicación

| Skill | Aplicación y límite |
|---|---|
| `brainstorming` | Recuperación de contexto y delimitación de cambios dentro de la dirección ya aprobada. Se respetó la orden de implementar sin reabrir aprobación artística. |
| `frontend-design`, `design-taste-frontend` | Identidad propia, composición y coherencia. Las recetas de sitios promocionales se adaptaron al uso operativo; no se atribuye ejecución ni aprobación de su gate. |
| `impeccable` | El cargador falló por permisos de caché. Se utilizó el contexto existente y `craft-floor` como fallback documentado, sin reinstalar herramientas. |
| `ui-ux-pro-max` | Consulta local sobre nombres accesibles de botones con iconos. Se aplicó su semántica al stack instalado, sin introducir las bibliotecas React sugeridas en ejemplos. |
| `emil-design-eng`, `make-interfaces-feel-better` | Feedback real, precisión de interacción, consistencia de estados y áreas de acción. |
| `animate`, `mobile-native` | Movimiento breve con tokens existentes, preferencia de movimiento reducido, drawer y ergonomía móvil; sin librerías adicionales ni afirmaciones de validación física. |
| Skills de QA y accesibilidad | Metodología, recorrido y evidencia según el registro específico de los informes V4. La disponibilidad de una skill no implica que su motor haya sido ejecutado. |
| `software-docs` | Documentación de diferencias, referencias a fuentes existentes y separación entre implementación, evidencia y aceptación pendiente. |
| Antigravity `performance`, `web-design-guidelines`; `animation-performance` | Medición local con condiciones explícitas y revisión estática de foco, movimiento y recursos. No se afirma rendimiento de campo ni fluidez física medida. |
| `qa-tester`, `playwright-cli` | Criterios de evidencia real y protección de secretos, adaptados a Playwright Core instalado. No se ejecutó una CLI ausente ni se publicaron issues/comentarios; el usuario autorizó implementación local y prohibió publicar. |

No se considera aplicada automáticamente cada skill instalada de animación o diseño. Los motores no disponibles y las verificaciones humanas pendientes se declaran en sus informes.

### Ajuste de tarjetas · 2026-12-04

Por solicitud del usuario, las tarjetas sin portada muestran ahora una fotografía exterior de la biblioteca local, con etiqueta «Imagen ilustrativa» y aclaración visible de que no corresponde al inmueble. Es una referencia de presentación: no se registra como fotografía de la propiedad y una portada cargada conserva prioridad. Se consultaron `brainstorming`, `impeccable` y `playwright-cli`; el cargador de Impeccable no pudo crear su caché y se aplicó el contexto existente y `craft-floor`. Build, Pint y carga de las ocho fotografías verificados; escritorio a 1440 px y móvil a 390 px, incluido tema oscuro, sin overflow. Capturas `photography/portfolio-cards-reference-{desktop,mobile}.png` bajo evidencia V4.
