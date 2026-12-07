# Ardila Property V3 — cambios implementados

Fecha: 2026-12-02. Continuidad del sistema existente. Dirección aprobada conservada: Editorial Private Brokerage y Obsidian Precision Terminal.

## Resultado por área

| Área | Cambio concreto |
|---|---|
| Confiabilidad | Cartera activa y ARV usan un scope común; cerradas, descartadas y archivadas se distinguen. Porcentajes calculados frente al precio publicado, con manejo de nulos y cero. |
| IA | Contadores reales/simulados independientes, latencia real y proveedor histórico. Condición general respaldada por evidencia de la vivienda. Validación y confirmación limitadas a los seis atributos autorizados. |
| Login | Ilustración arquitectónica geométrica original, composición equilibrada, formulario prioritario en móvil, contraseña visible/oculta y estado real de envío. |
| Navegación | Sidebar persistente colapsable en escritorio, menú móvil con foco, Escape e inert, preferencias de tema y contexto móvil corto. Se elimina la acción duplicada de nueva propiedad en navegación inferior. |
| Dashboard | Jerarquía financiera, explicación del ARV, estados diferenciados, barras horizontales, datos textuales accesibles, actividad acotada y paneles sin altura forzada. |
| Cartera | Búsqueda, estados con conteos, filtros, orden visible, limpieza, paginación, acciones por fila y apertura clara desde tarjetas móviles. |
| Registro y edición | Navegación por cinco secciones, progreso de obligatorios, protección de cambios, errores enlazados y datos conservados. El workbench compara valores actuales y nuevos y permite confirmación selectiva. |
| Ficha y comparables | Secciones enlazables, responsable y fuente original, franja financiera, características, negociación e historial de extracciones. Las diferencias de precio no prometen beneficio. |
| Reportes | Resúmenes, distribución de estados y tablas filtrados; real/simulado diferenciados, exportaciones coherentes y CSV protegido frente a fórmulas. |
| Evaluación | Instrucciones OE4, sesiones y mediciones reales, casos emparejados y ausencia explícita de medición. Se retiraron resultados correctos prellenados. |
| Usuarios | Alta mediante diálogo nativo, analista por defecto, identidad, idioma, estado y acciones. Backend protege al último administrador activo. |
| Auditoría | Nombres legibles, recursos históricos correctos, metadatos y JSON en detalle autorizado. No se altera el historial. |
| Perfil | Identidad, información personal, idioma, apariencia y seguridad con controles funcionales. |
| ES/EN y temas | Traducción de presentación, incluidos estados y paginación; originales y valores internos conservados. Controles, diálogos y superficies adaptados a ambos temas. |

## Sistema y rendimiento

Se refina el sistema CSS existente. Georgia sustituye a Instrument Serif en títulos; Plus Jakarta Sans se mantiene para operación, servida localmente con el Vite instalado. La alternativa evita condensación y solicitudes de Google Fonts durante el uso. Playfair Display aportaría mayor contraste y DM Serif Display más peso; se eligió la alternativa de menor condensación sin añadir otra familia remota al flujo operativo. No se afirma una comparación experimental de esas dos fuentes.

El bundle JS pasó de 747,09 KB a aproximadamente 271,68 KB; comprimido, de 200,45 KB a 93,64 KB. La mejora procede de importar únicamente los iconos utilizados. No equivale a una medición de Core Web Vitals en usuarios reales. No se añadieron librerías ni se cambiaron dependencias.

## Movimiento revisado

| Antes | Después | Motivo |
|---|---|---|
| Chart.js ignoraba movimiento reducido | Animación desactivada bajo `prefers-reduced-motion` | La preferencia se respeta también en JS. |
| Navegación móvil podía devolver foco antes de retirar inert | Retorno de foco después del siguiente ciclo de Alpine | Escape devuelve el foco a un control disponible. |
| Confirmación podía mostrar éxito con error HTTP | Estado de procesamiento, bloqueo de doble envío y aplicación tras respuesta válida | El feedback corresponde al estado persistido. |
| Fuente remota y cambios de tipografía por fallos de red | Fuente local y fallback editorial | Se mantiene legibilidad con red restringida. |

No se añadieron entradas decorativas que retrasen el trabajo, gráficos históricos inventados, controles ficticios o fotografías falsas de propiedades.

## Evidencia y aceptación

| Pantalla | Referencia previa conservada | V3 final |
|---|---|---|
| Login, 1440 px | [Antes](../evidence/v3/before/login-1440.png) | [Después](../evidence/v3/after/login-1440.png) |
| Dashboard, 1440 px | [Antes visual, P0 parcial](../evidence/v3/before/dashboard-1440.png) | [Después](../evidence/v3/after/dashboard-1440.png) |
| Dashboard móvil | [Antigravity, 390 px](evidence-after/11_dashboard_vp_390_mobile.png) | [V3, 390 px](../evidence/v3/mobile/dashboard-390.png) |
| Usuarios móvil | — | [Tarjetas y acciones](../evidence/v3/mobile/users-390.png) |
| Perfil oscuro | — | [Preferencias y seguridad](../evidence/v3/dark/profile.png) |
| Revisión IA | — | [Respuesta simulada identificada](../evidence/v3/after/ai-preview-simulated.png) |

Las capturas y salidas de pruebas son reales y se detallan en [V3_TEST_REPORT.md](../testing/V3_TEST_REPORT.md). El inventario y los hallazgos iniciales están en [V3_AUDIT.md](V3_AUDIT.md); los tokens, en [V3_DESIGN_SYSTEM.md](V3_DESIGN_SYSTEM.md).

La validación técnica local no reemplaza la aceptación comercial, mediciones académicas, lector de pantalla, móvil físico o controles operativos de producción. Para continuar sin repetir el análisis inicial: [HANDOFF.md](../HANDOFF.md).
