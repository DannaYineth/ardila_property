# V4 — rendimiento local

Fecha: 2026-12-03. Evidencia de laboratorio, sin datos de campo/RUM. No certifica Core Web Vitals ni cumplimiento de los objetivos p95 de arquitectura.

Reverificación del 2026-12-04: nueve muestras locales de navegación registradas en `docs/evidence/v4/finalization-2026-12-04/desktop/performance-results.json`, sin solicitudes de fuentes remotas. Build actual: CSS 88,44 KB (17,99 KB gzip) y JavaScript 273,65 KB (94,45 KB gzip). Estas mediciones conservan las condiciones y límites del laboratorio; no establecen mejora frente a la ronda anterior ni rendimiento de producción.

## Comparación de artefactos

| Artefacto Vite | V3 verificada | V4 | Interpretación |
|---|---:|---:|---|
| JavaScript | 271,68 KB / 93,64 KB gzip | 271,68 KB / 93,64 KB gzip | Sin aumento; sin dependencias nuevas |
| CSS de aplicación | 81,53 KB / 16,68 KB gzip | 83,70 KB / 17,12 KB gzip | +2,17 KB, +0,44 KB gzip por controles, drawer y estados |
| Fuentes | Locales vía `@fonts` | Misma integración | Cero peticiones runtime a Google Fonts observadas |

SVG de marca originales, sin fotos remotas ni recursos externos embebidos. Se conservan tamaños de imagen declarados, imports Lucide acotados y preferencia de movimiento reducido de Chart.js. No se impuso otro cargador de fuentes.

## Mediciones

Chrome headless, viewport 1440×900, movimiento reducido, CPU×1, latencia de red 0 y throughput sin límite, caché habilitada tras una navegación de calentamiento. Tres reloads por ruta; PHP development server y carga del equipo afectan los resultados. LCP/CLS observados hasta 250 ms tras fuentes y dos frames; no son métricas de sesión completa. [Nueve muestras y estadísticos](../evidence/v4/desktop/performance-results.json).

| Ruta | TTFB mediana [rango] ms | Carga mediana [rango] ms | LCP observado mediana [rango] ms | CLS observado máximo |
|---|---:|---:|---:|---:|
| Login | 46,5 [30,7–49,6] | 100,2 [99,4–163,4] | 120 [88–180] | 0 |
| Dashboard | 73,4 [65–75,8] | 168,9 [150,3–169,1] | 176 [144–176] | 0,00213 |
| Cartera | 61,2 [50,9–84,9] | 143,9 [135,5–152,5] | 152 [140–156] | 0 |

No existen tiempos de navegación V3 medidos con condiciones equivalentes. Solo se compara directamente el tamaño de artefactos; no se afirma que V4 cargue más rápido. El script no mide INP, p95 de API ni latencia actual de Gemini. Las mediciones no se usan para inventar porcentajes de mejora.

## Revisión técnica y pendientes

Se conservan eager loading de relaciones de cartera/dashboard y paginación existente. No se introdujeron consultas nuevas para filtros de usuarios: el backend ya las soportaba. El bloqueo de evaluación serializa solo operaciones sobre una sesión y necesita observación bajo carga operativa.

Hipótesis estática, sin benchmark: el listado de evaluación calcula métricas por sesión y puede aumentar consultas al crecer su número. Medir conteos/tiempos y volumen representativo antes de cambiar consultas o paginación. No se declara ausencia universal de N+1.

Pendiente: traza de interacciones bajo CPU/red móvil, sesiones largas, consultas en volumen, pruebas de carga, caché/compresión en servidor final y RUM si se despliega en un entorno autorizado. La emulación de tamaños no prueba fluidez en hardware físico. No se modificó infraestructura ni se incorporaron librerías por motivos estéticos.
