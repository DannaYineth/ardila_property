# V4 — accesibilidad

Fecha: 2026-12-03. Objetivo WCAG 2.2 AA. **Conformidad global indeterminada.**

Reverificación del 2026-12-04: 55 registros focalizados sin hallazgos deterministas y nueve observaciones que requieren revisión humana. Evidencia nueva en `docs/evidence/v4/finalization-2026-12-04/desktop/accessibility-results.json`, sin sustituir la ronda anterior. La galería añade mensaje de estado ante fallo de fotografía, reintento y bloqueo de ampliación mientras la imagen no está disponible; su recuperación se verificó con un 503 simulado en ambos roles. Los límites de conformidad descritos abajo siguen vigentes.

## Alcance y método

Revisión estructurada del producto local Blade/Tailwind/Alpine, formularios, navegación, tablas y Chart.js. Se consultaron `accessibility-audit`, `accessibility-fix`, `accessibility-diff` y las guías de inspección. No están disponibles las herramientas ni el paquete AccessLint: no se ejecutó su motor ni su diff con stash. Tampoco se atribuye una auditoría axe o Lighthouse. Se aplicó la secuencia de línea base, hallazgo, corrección y verificación con DOM/CDP y teclado, con límites explícitos.

Muestra estructurada: autenticación/recuperación/restablecimiento, dashboard, cartera, registro/edición/detalle, reportes, evaluación, usuarios, auditoría y perfil; temas claro/oscuro; drawer móvil abierto/cerrado, sidebar colapsado, formulario inválido, diálogo de usuarios, perfil con teclado y confirmación IA. No hubo selección aleatoria formal ni pruebas con tecnología de asistencia.

La línea base V3 produjo 30 registros sin hallazgos dentro de su alcance. V4 produce **55 registros**, cero hallazgos deterministas y nueve muestras con flags de tamaño de breadcrumbs. La ampliación del alcance impide interpretar la diferencia de conteos como una mejora porcentual. [JSON verificable](../evidence/v4/desktop/accessibility-results.json).

## Hallazgos y correcciones

| Hallazgo | Evidencia / severidad | Corrección y verificación |
|---|---|---|
| Resumen financiero de reportes desborda a 320 px | Verificado; moderado; relacionado con 1.4.10 | Una columna en teléfono, dos desde sm y cuatro desde xl. Repetición sin overflow; se conserva el tamaño de texto. |
| Sección activa y nombre en navegación colapsada | Inspección estática y DOM; mejora de 1.3.1/4.1.2 | `aria-current`, nombres accesibles y tooltip con foco. Indicador de cartera coherente también en crear/editar. |
| Preferencia de tema con etiqueta fija en español | Inspección de plantilla | Nombre dinámico localizado ES/EN. |
| Recuperación sin anuncio de resultado/error | Inspección de plantilla | `role=status` y `role=alert`; feedback real de envío. |
| Breadcrumbs de aproximadamente 20 px de alto | Flag, no fallo automático; 2.5.8 | Nueve muestras; nombres y foco visibles. Revisar las excepciones de enlaces inline/espaciado con una persona. No se declara aprobación de todo el criterio. |

## Estado por criterio

Las verificaciones observadas no equivalen a aprobar cada criterio en todas las páginas/estados.

| Criterios | Evidencia disponible | Estado del alcance completo |
|---|---|---|
| 1.1.1 | Marca decorativa con texto equivalente; canvas con nombre y datos textuales | Indeterminado: revisión humana de todas las alternativas pendiente |
| 1.3.1, 3.3.2, 4.1.2 | Labels, IDs únicos, nombres y árbol CDP en muestra; diálogos nativos | Indeterminado: lector de pantalla pendiente |
| 1.4.3 | Sin contraste de texto medible fallido en dos temas | Indeterminado: fondos complejos, estados no ejercitados y no textual sin cobertura completa |
| 1.4.10 | Ocho tamaños y viewport de 320 px sin overflow de documento; tablas con scroll local | Indeterminado: aproximación de reflow, no zoom real al 400 % |
| 2.1.1, 2.4.3, 2.4.7, 2.4.11 | Tab, Escape, retorno de foco, inert, menú de perfil y resumen de errores verificados | Indeterminado: no todos los recorridos o estados posibles ejercitados |
| 2.5.8 | Controles principales táctiles; breadcrumbs señalados | Indeterminado: revisión de excepciones y todos los objetivos pendiente |
| 3.3.1 | Errores de formulario y validación enlazada; valores conservados | Indeterminado: muestra funcional limitada |
| Movimiento | CSS y Chart.js respetan reducción; nueva entrada de autenticación solo en no-preference | No acredita conformidad AA completa; 2.3.3 es AAA |
| Resto de criterios AA | Sin evidencia suficiente o aplicabilidad formalmente cerrada | Indeterminado; no se cuentan como pass ni N/A |

No se ha cerrado un ledger de conformidad WCAG completo. No se observaron fallos deterministas pendientes en la muestra; ello no significa cero barreras en el producto.

## Validación humana pendiente

NVDA con Chrome/Firefox y VoiceOver con Safari: navegación, tablas, modales, errores y resultados IA. Zoom real, modo de alto contraste, contraste no textual, nombres anunciados y orden de lectura. iOS/Android físicos: teclado virtual, safe areas, foco y controles inferiores. Las capturas [reflow reportes](../evidence/v4/mobile/a11y-reports-320.png), [registro](../evidence/v4/mobile/a11y-properties-create-320.png) y [drawer](../evidence/v4/interactions/a11y-mobile-drawer-open.png) son evidencia visual complementaria.
