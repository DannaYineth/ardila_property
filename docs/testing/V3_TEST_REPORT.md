# Ardila Property V3 — informe de pruebas

Fecha: 2026-12-02. Entorno local Windows, PHP 8.6.0, Laravel 13.45.0, PHPUnit 12.5.45 y Chrome con Playwright Core instalado. No es una certificación de producción.

## Resultados

| Verificación ejecutada | Resultado |
|---|---|
| Línea base antes de cambios V3 | 20 pruebas, 126 aserciones aprobadas |
| `php artisan test --compact`, cierre final | **62 pruebas, 1.740 aserciones aprobadas**; 13,14 s en la última ejecución |
| `php vendor/bin/pint --dirty --format agent` | Aprobado; se aplicó formato durante desarrollo |
| `php vendor/bin/pint --test` | Aprobado |
| `composer.cmd check-platform-reqs` | Todos los requisitos instalados satisfechos |
| `npm.cmd run build` | Aprobado, sin advertencias finales de tamaño de chunk o fontaine |
| `php artisan view:cache --no-interaction` | Blade compilado correctamente |
| `composer.cmd audit --format=json` | Sin advisories conocidos ni paquetes abandonados en la consulta ejecutada |
| `npm.cmd audit --json` | Cero vulnerabilidades conocidas en la consulta ejecutada |
| Matriz Chrome `browser-v3.mjs after` | **174 comprobaciones**, cero desbordamientos de documento, cero errores JS/consola/red inesperados |
| Interacciones Chrome | **10 escenarios aprobados**, cero errores de página |
| Revisión focalizada de accesibilidad | 10 rutas, dos temas y árboles CDP: 30 registros; resultado final en JSON |
| `git diff --check` | Sin errores de whitespace; Windows puede avisar de normalización CRLF/LF |
| `npx.cmd skills list -g` | Ejecutado correctamente; inventario global confirmado sin reinstalar skills |

Los resultados de auditoría de dependencias son una consulta puntual, no garantía frente a vulnerabilidades futuras. No se ejecutaron actualizaciones automáticas.

## Cobertura funcional

| Área | Evidencia automatizada |
|---|---|
| Cartera y finanzas | `PortfolioReportingTest`: activos, terminales y archivados; suma ARV; denominador correcto; oferta independiente; negativos, nulos y cero; proveedor histórico; filtros de resúmenes, distribución, tablas y CSV |
| IA semántica | `AiSemanticsV3Test`: habitación frente a vivienda, porche/sótano/jardín, condición explícita, contradicciones, garaje ausente o negativo, baños fraccionarios, descripciones incompletas, ES/EN y ataques de instrucciones de los casos registrados |
| Confirmación IA | `AiConfirmationV3Test` y suites existentes: seis claves y rangos, estados no confirmables, propiedad autorizada, extracción propia confirmada, vínculo único y ausencia de cambios financieros automáticos |
| Roles y cuentas | `AccountSecurityV3Test` y suites existentes: último administrador, cuenta inactiva, recuperación con token de un solo uso, acceso de analista y administrador, perfil y contraseña |
| Localización | `TranslationsV3Test`: cobertura y paridad de catálogos, rutas EN, estados internos sin mutación, recursos históricos y paginación ES |
| Dominio preservado | Suites originales de comparables, concurrencia optimista, archivo, evaluación académica y validación de esquema |

El conjunto local visible mostró siete propiedades históricas, cinco activas y ARV activo de USD 1.705.000,00. Mostró dos extracciones reales y siete simuladas. Son resultados leídos de la aplicación, no constantes incorporadas al cálculo. Las pruebas financieras usan otros importes y estados para evitar depender del conjunto local.

La confirmación de un dato solo mide revisión humana. No demuestra que el dato sea correcto; la exactitud académica se calcula en el módulo OE4 a partir de mediciones registradas. No se inventaron casos ni resultados académicos para QA.

## Navegador, responsive y evidencias

Se usó Chrome real en modo headless, no imágenes conceptuales. Tamaños: 1920×1080, 1440×900, 1366×768, 1024×768, 768×1024, 390×844 y 360×800. Se recorrieron administrador y analista. Se verificó el rechazo 403 esperado para el analista en usuarios y auditoría; esos rechazos no se contabilizan como errores inesperados.

Rutas: login, dashboard, cartera, registro, edición y detalle de propiedad, edición de comparable, reportes, evaluación y sesión, usuarios, auditoría y perfil. Las rutas autenticadas principales tienen capturas claras, oscuras y móviles. El flujo de restablecimiento se verificó mediante PHPUnit con notificaciones falsas, sin enviar correo externo.

Los 10 escenarios de interacción cubren contraseña visible/oculta, sidebar persistente, foco/Escape y administración móvil, diálogo de usuarios y rol predeterminado, detalle de auditoría, persistencia de tema, filtros, resumen de errores enfocable, extracción y confirmación selectiva con fallo HTTP previo, e idioma EN con retorno a ES.

La interacción IA usa respuestas interceptadas y etiquetadas como simuladas: comprueba que no se apliquen datos antes de confirmar, que el error 422 conserve campos, que el éxito aplique únicamente lo seleccionado, que condición general quede desconocida en el caso de la cocina y que las cifras financieras permanezcan intactas. Los fragmentos de evidencia se verifican como subcadenas literales del original. No se consumió Gemini ni se guardaron propiedades desde el navegador.

Archivos de resultados:

- [`browser-results.json`](../evidence/v3/after/browser-results.json).
- [`interaction-results.json`](../evidence/v3/after/interaction-results.json).
- [`accessibility-results.json`](../evidence/v3/after/accessibility-results.json).
- Capturas de escritorio en `docs/evidence/v3/after/`; móviles finales en `docs/evidence/v3/mobile/`; temas en `docs/evidence/v3/dark/`.

Las capturas originales de Antigravity permanecen en `docs/evidence/` y `docs/design/evidence-after/`. `v3/before` se tomó después de una corrección parcial P0: sirve de comparación visual, no de línea base funcional intacta. Algunos archivos de iteraciones previas se conservan por trazabilidad; usar los directorios y tamaños finales indicados arriba.

## Accesibilidad y movimiento

Revisión con objetivo WCAG 2.2 AA de nombres, labels, roles, foco, Escape, `inert`, orden de teclado, datos textuales de gráficos, identificadores duplicados, contraste de texto medible y movimiento reducido. El chequeo usa DOM renderizado y árboles de accesibilidad de Chrome. Se corrigieron texto secundario sobre Ivory, dorado financiero sobre blanco, paginación oscura, controles sin nombre y foco al cerrar el menú.

No se ejecutó el motor AccessLint. El script focalizado no sustituye axe, Lighthouse ni una evaluación WCAG-EM completa. Excluye fondos complejos y contenido realmente oculto; no evalúa automáticamente todos los estados de hover/foco, contraste no textual, zoom ni todas las técnicas WCAG. Su ausencia de hallazgos solo se refiere a las comprobaciones declaradas.

| Criterio / área | Evidencia y límite |
|---|---|
| 1.1.1, gráficos | Nombres y alternativas textuales presentes en dashboard; no se afirma evaluación universal de contenido no textual |
| 1.3.1 y 4.1.2 | Labels, tablas, diálogos y árbol CDP inspeccionados en las muestras; revisión con lector de pantalla pendiente |
| 1.4.3 | Contraste de texto visible medible revisado en ambos temas; fondos complejos y estados no ejercitados requieren revisión humana |
| 1.4.10 | Sin desbordamiento de documento en la matriz; prueba de zoom al 400 % pendiente |
| 2.1.1, 2.4.3 y 2.4.7 | Escenarios de teclado, foco, resumen de errores y cierre con Escape aprobados; no equivale a cobertura de todos los recorridos posibles |
| 2.3.3 | Movimiento reducido aplicado a CSS y Chart.js; se usó emulación reduce en las capturas |
| 3.3.1, 3.3.2 | Errores y campos relacionados; resumen enfocable y validaciones verificadas |
| Conformidad AA completa | **Indeterminada**, requiere motor completo, tecnología de asistencia y revisión humana |

Validación humana pendiente: NVDA con Chrome/Firefox, VoiceOver con Safari, zoom, alto contraste y teléfono físico iOS/Android. La emulación no acredita comportamiento de teclado virtual, safe areas o gestos del dispositivo.

## Incidentes resueltos y límites

Durante desarrollo hubo dos ejecuciones concurrentes sobre `ardila_property_test`, con conflictos de DDL. Se repitieron secuencialmente y la suite final pasó; la base principal no se usó para operaciones destructivas. Se corrigieron errores intermedios de compilación de Blade y de callbacks de pruebas; no se ocultaron fallos reduciendo aserciones.

La fuente remota falló bajo red restringida. Se reemplazó su entrega por fuentes locales usando el soporte instalado de Vite, sin añadir dependencias. El bundle JS quedó en 271,68 KB, 93,64 KB gzip, frente a 747,09 KB y 200,45 KB iniciales; no es una medición de rendimiento de campo.

No se verificaron despliegue, TLS, SMTP real, carga concurrente de producción, recuperación de backups ni infraestructura externa. No se emitió una nueva solicitud real a Gemini por gasto innecesario. El modelo y la integración existentes se preservan; HTTP fake verifica el contrato. El guard semántico es conservador y no garantiza exactitud universal ni protección absoluta contra prompt injection.

La validación académica y comercial requiere aceptación de sus responsables. No se declara el sistema listo para producción.
