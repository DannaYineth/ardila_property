# Ardila Property V3 — Auditoría de continuidad

Fecha: 2026-12-02. Rama de trabajo: `feature/product-design-v3`.

La revisión parte de la aplicación existente y conserva los cambios pendientes de `feature/premium-ui-redesign`. No se creó una aplicación nueva, no se descartaron archivos, no se cambió el modelo Gemini y no se publicó el repositorio.

Contenido: [fuentes](#fuentes-y-verificación), [hallazgos](#hallazgos-y-correcciones-prioritarias), [evidencia automatizada](#evidencia-financiera-automatizada), [skills](#skills-consultadas-y-aplicación) y [límites](#límites-de-la-auditoría).

## Fuentes y verificación

Se revisaron `AGENTS.md`, `CLAUDE.md`, README, documentación de negocio, progreso, auditoría y sistema de diseño previos, código de los módulos, configuración de pruebas y dependencias. No existe `.ai/rules` en la copia inspeccionada. El documento académico binario `F-DC-124.doc` fue identificado; su extracción de texto local preexistente permitió contrastar objetivos sin copiar datos personales a la documentación V3. Se mantiene el Objetivo Específico 4: evaluar campos correctamente extraídos y reducción de errores con mediciones registradas.

La comprobación inicial confirmó Laravel 13.45.0, PHP 8.6.0 y PHPUnit 12.5.45 mediante herramientas locales. La suite previa pasó con **20 pruebas y 126 aserciones**. La compilación Vite y `composer check-platform-reqs` también pasaron. Estos resultados son una línea base, no una certificación de producción.

Durante integración, `composer audit` y `npm audit` informaron **cero advisories conocidos** para las dependencias instaladas. La selección de los iconos Lucide utilizados redujo el bundle JavaScript de **747.09 a 271.62 KB** sin comprimir y de **200.45 a 93.64 KB** gzip en la compilación comparada. Son tamaños de artefactos; no constituyen una medición de Core Web Vitals ni sustituyen una auditoría de seguridad de la aplicación.

Las capturas de Antigravity permanecen en `docs/evidence/` y `docs/design/evidence-after/`. Las capturas de `docs/evidence/v3/before/` constituyen una referencia visual previa al refinamiento V3, tomada cuando algunas correcciones P0 del backend ya estaban aplicadas: por ejemplo, el dashboard muestra ARV activo de $1,705,000 mientras todavía etiqueta siete registros como activos. No deben usarse como una línea base funcional íntegra anterior a V3. El registro de navegador asociado está en `before/browser-results.json`.

## Hallazgos y correcciones prioritarias

| Prioridad | Hallazgo comprobado | Corrección o criterio de cierre |
|---|---|---|
| P0 | `DashboardController` contaba todas las propiedades no archivadas como cartera y acumulaba todos sus ARV. | `Property::activePortfolio()` excluye estados terminales, cerrada, descartada, archivada y eliminación lógica. El ARV se suma exclusivamente sobre esta consulta. |
| P0 | El porcentaje de cartera mezclaba oferta o precio publicado como numerador y dividía por ARV. | Accessors reutilizables calculan `(ARV - precio publicado) / precio publicado * 100`, con dos decimales, `null` sin ARV o denominador cero. La oferta no interviene. Es diferencia de precios; no ROI. |
| P0 | La media de latencia incluía simulaciones y la visualización identificaba toda extracción como Gemini. | Conteos reales y simulados separados; latencia nullable calculada solo con eventos reales y proveedores históricos obtenidos de cada registro. |
| P0 | El resumen y las extracciones de reportes ignoraban filtros aplicados a la tabla de propiedades. | Consultas reutilizadas para tablas, resumen y exportación; fechas válidas y orden cronológico de rango verificados. |
| P0 | El CSV escribía texto controlado por usuarios sin protección de fórmulas. | Se antepone apóstrofo a prefijos `=`, `+`, `-`, `@`, tabulaciones/saltos y prefijos con espacios, incluidos espacios Unicode. |
| P0 | El simulador reconocía “good condition” en cualquier habitación como condición general. | Revisión semántica conservadora y regresiones para condición parcial, contradicciones, datos incompletos y texto no confiable; consultar pruebas IA y reporte final. |
| P0 | `confirmAndApply` aplicaba valores antes de esperar confirmación HTTP e ignoraba respuestas fallidas. | La UI debe esperar una respuesta satisfactoria, bloquear doble envío y conservar valores previos ante error. La confirmación humana permanece obligatoria. |
| P1 | Dashboard con serif estrecha, etiquetas pequeñas y panel reciente estirado por la actividad. | Tipografía editorial de menor condensación, jerarquía de datos y paneles de altura independiente. |
| P1 | Formularios largos con etiquetas sin asociación programática y trabajo IA alejado del contexto. | Navegación por secciones que conserva los campos, labels asociados, resumen de errores y protección frente a pérdida de cambios. |
| P1 | Drawer móvil fuera de pantalla mantenía enlaces alcanzables por teclado. | Retirar contenido cerrado del recorrido de foco, cierre con Escape y foco de retorno; verificar en navegador. |
| P1 | Canvas sin alternativa textual y animaciones independientes de la preferencia de movimiento reducido. | Nombres accesibles, datos textuales y animación Chart.js ajustada a `prefers-reduced-motion`. |
| P2 | Alta de usuarios permanente y rol administrador susceptible de quedar seleccionado por defecto. | Acción explícita “Nuevo usuario”, diálogo accesible y rol de menor privilegio. Protección del último administrador debe verificarse en backend. |
| P2 | Auditoría exponía JSON y códigos; traducciones ES/EN incompletas. | Eventos legibles y detalle técnico bajo acción explícita; traducción de presentación, conservando valores internos y texto original del inmueble. |

Las filas anteriores distinguen los defectos encontrados del criterio requerido. El estado de cierre efectivo de las interacciones y de la regresión completa se registra en [V3_REDESIGN_REPORT.md](V3_REDESIGN_REPORT.md) y [V3_TEST_REPORT.md](../testing/V3_TEST_REPORT.md); no se presupone que una corrección de código equivale a una prueba de navegador aprobada.

## Evidencia financiera automatizada

`tests/Feature/PortfolioReportingTest.php` verificó **8 pruebas y 64 aserciones**, aprobadas sobre `ardila_property_test` en 4.425 segundos: cartera activa y ARV, exclusión de terminales y archivados, diferencia porcentual con oferta ausente y valores cero, separación real/simulada, ausencia de latencia real, filtros y CSV. Incluye búsqueda, límites de precio, dormitorios y orden del CSV de cartera. La ejecución inicial previa a esta última regresión fue de 7 pruebas y 61 aserciones; el resultado completo de integración se encuentra en el informe de pruebas.

No se codifican los importes del conjunto local en las consultas. Los ARV son estimaciones manuales de analistas; una confirmación de extracción no prueba exactitud académica y ninguna diferencia de precio representa una utilidad garantizada.

## Skills consultadas y aplicación

| Skill | Uso efectivo en esta continuidad |
|---|---|
| `brainstorming` | Lectura del contexto y alcance; se respetó la dirección ya aprobada y la orden de no generar nuevas propuestas. |
| `frontend-design` | Lectura del SKILL.md solicitado; composición editorial, tipografía con funciones distintas y revisión de capturas de la aplicación real. |
| `design-taste-frontend` | Lectura del SKILL.md solicitado; criterio de identidad propia, bordes alineados y feedback discreto. Sus recetas de marketing de una sección por pantalla, dealers y efectos no se ejecutan sobre el espacio operativo: prevalecen el brief, los datos reales y el sistema existente. No se atribuye un GATE PASS a esa herramienta. |
| `ui-ux-pro-max` | Lectura del SKILL.md y búsqueda local `error summary validation` en UX y `forms validation blade` en stack Laravel. Se aplicó resumen enfocable con enlaces, errores por campo, conservación de entradas y formularios Blade; no se generó otro sistema visual. |
| `impeccable` y referencias `polish` / `craft-floor` | Criterios para refinamiento del sistema existente, estados, contraste y verificación visual. El cargador automático no ejecutó por permisos de caché; no se reinstaló. |
| `emil-design-eng` | Revisión de interacción y precisión operativa, adaptada a Blade y Alpine.js. |
| `mobile-native` | Reglas de tamaños táctiles, safe areas y limitación explícita de la emulación frente a hardware real. |
| `review-animations` | Revisión de movimiento consultada durante el refinamiento; transiciones breves, operativas y compatibles con movimiento reducido. |
| `accessibility-audit` / `accessibility-inspect` | Metodología consultada; la disponibilidad limitada del motor automatizado impide atribuirle una ejecución o afirmar conformidad WCAG completa. |
| Antigravity `performance`, `accessibility`, `web-design-guidelines` | Lectura de las reglas accesibles en `.gemini/config/skills`; los hallazgos de código se distinguen de mediciones y de conformidad WCAG. |
| `playwright-cli` | Consulta del flujo de QA. La ejecución de navegador usa herramientas realmente disponibles, sin atribuir ejecuciones a una CLI ausente. |
| `qa-tester` | Criterios de evidencia verificable y protección de secretos; no se publican issues ni se cambia un estado externo porque el usuario prohibió publicar. |
| `software-docs` | Estructura y trazabilidad de esta auditoría y del sistema V3; referencias de documentación técnica y QA consultadas. |

La skill `testing-best-practices` citada por AGENTS no apareció en los catálogos locales inspeccionados. Se siguieron las convenciones PHPUnit del repositorio, pruebas de comportamiento y aislamiento de BD. No se instalaron skills ni se incorporó React.

El inventario se verificó además ejecutando realmente `npx.cmd skills list -g`: confirmó las cinco skills de dirección creativa y las tres de Antigravity solicitadas. La primera ejecución aislada falló por acceso al registro; la ejecución autorizada terminó correctamente sin reinstalar skills.

## Correcciones finales comprobadas

Se añadieron validación semántica conservadora de condición general, protección del último administrador y de cuentas desactivadas, recuperación completa de contraseña, recursos históricos de auditoría, traducciones y paginación temática. La revisión encontró y corrigió el caso de porche/sótano/jardín y la incoherencia entre condición propuesta y descripción original. Las fuentes operativas se sirven localmente para eliminar el fallo de Google Fonts bajo red restringida.

Se verificaron contraste de texto, nombres accesibles, identificadores y árboles de accesibilidad con Chrome. Esta revisión focalizada no es la ejecución del motor AccessLint ni certificación WCAG. El cierre numérico definitivo está en el informe de pruebas; los conflictos temporales de pruebas concurrentes se resolvieron mediante ejecución secuencial sin usar la base principal.

## Límites de la auditoría

Una captura o una prueba automática no demuestran accesibilidad completa, seguridad operacional ni exactitud universal de un proveedor NLP. Se requieren las verificaciones finales de temas, perfiles, idiomas, viewports y errores, revisión humana de accesibilidad y validación de operación antes de una declaración de producción. El trabajo pendiente y los comandos de continuidad se concentran en [HANDOFF.md](../HANDOFF.md).
