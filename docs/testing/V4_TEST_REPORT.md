# V4 — verificación local

Fecha: 2026-12-03. Rama `feature/product-experience-v4`. Propuesta UTS `65-2026-273`.

## Cierre local · 2026-12-04

- Suite final: **74 pruebas / 2.113 aserciones**, 10,295 s. Incluye tres regresiones de seguridad del entorno de pruebas; todas las suites de BD se ejecutaron secuencialmente contra `ardila_property_test`, con URL explícita y sin caché de configuración. Una prueba de arranque con base inexistente fue rechazada intencionadamente antes de iniciar migraciones.
- Fotografías: **40 comprobaciones de solo lectura**, administrador y analista, sin errores de página. Incluyen un 503 simulado, mensaje de fallo, ampliación bloqueada, reintento exitoso y apertura posterior del diálogo. No se ejecutó la fixture de carga/borrado en esta ronda; las 43 comprobaciones con escritura documentadas más abajo corresponden al 2026-12-03.
- Interacciones: **15 escenarios aprobados**. Accesibilidad focalizada: **55 registros**, sin hallazgos deterministas y nueve observaciones de revisión humana. El alcance sigue sin constituir conformidad WCAG.
- Responsive: **490 registros**, sin overflow ni errores inesperados; nueve muestras locales de rendimiento. Se registraron dos cancelaciones opcionales del favicon durante navegación y se verificó su respuesta directa HTTP 200/SVG, sin ocultar otros fallos de red.
- Build, Pint, compilación Blade, requisitos de plataforma y `git diff --check` aprobados. **44 rutas / 12 migraciones aplicadas**; la fotografía ya había añadido cuatro rutas y una migración. No se aplicaron migraciones a la base principal durante este cierre.
- Composer: cero advisories y paquetes abandonados; npm: cero vulnerabilidades conocidas en la consulta actual. No se actualizaron dependencias.
- La base principal conserva ocho propiedades y cero registros `property_images`; las referencias de tarjetas no se guardan como fotografías del inmueble. No hubo llamadas facturables a IA ni publicación.

Evidencia de esta ronda: [`finalization-2026-12-04`](../evidence/v4/finalization-2026-12-04/). Los cuatro scripts V4 admiten `ARDILA_QA_EVIDENCE_ROOT` para separar las salidas de cada ronda y conservar las anteriores. El recorrido responsive busca comparables en otras propiedades cuando la primera no los tiene, para evitar una omisión dependiente del orden del listado. Los resultados responsive definitivos están en el JSON de esta ronda.

Skills consultadas: `brainstorming`, `impeccable` (contexto existente y `craft-floor`; cargador indisponible por caché), `playwright-cli` (se usa Playwright Core instalado) y criterios de evidencia/secretos de `qa-tester`. No se usó su flujo de gestor externo ni se publicaron issues. `testing-best-practices` sigue sin encontrarse en las ubicaciones globales y Antigravity indicadas; se conservaron las convenciones PHPUnit existentes.

## Línea base y entorno

V3 se verificó antes de editar: 62 pruebas / 1.740 aserciones, build, Pint, requisitos de plataforma, 40 rutas y 11 migraciones aplicadas. El recorrido de recuperación produjo 167 registros responsive, 10 interacciones y 30 registros de accesibilidad focalizada sin fallos. El recorrido de recuperación no volvió a ejecutar las siete capturas responsive del login de la fase `after`; por ello no se atribuyen 174 a esa ejecución. Punto de restauración local: `ffddef1`, posterior a `e7b1ecd`. No hubo push, merge ni despliegue.

MySQL estaba detenido. Se inició la instancia existente en `127.0.0.1:3306`, con datos en `C:/Users/ESSA18/AppData/Local/ardila-mysql-data`; no se inicializó ni sembró la base principal. PHPUnit utiliza `ardila_property_test`, sin caché de configuración ni variables DB heredadas detectadas. Suites de BD ejecutadas secuencialmente.

Versiones confirmadas: PHP 8.6.0, Laravel 13.45.0, PHPUnit 12.5.45, Pint 1.32.3, Vite 8.4.1. Chrome headless y Playwright Core instalados. PHP emite avisos de extensiones cargadas dos veces: son una incidencia de configuración local, no pruebas fallidas; no se modificó el PHP global.

## Resultados anteriores · 2026-12-03

| Comando / comprobación | Resultado |
|---|---|
| `php artisan test --compact` | 71 pruebas, 2.101 aserciones, 9,386 s; incluye seis pruebas de fotografías (75 aserciones) |
| `php vendor/bin/pint --dirty --format agent` | Aprobado; formato aplicado a PHP modificado |
| `npm.cmd run build` | Aprobado; sin dependencias nuevas |
| `composer.cmd check-platform-reqs` | Aprobado |
| `php artisan view:cache --no-interaction` | Aprobado |
| `php artisan route:list --except-vendor` | 40 rutas; sin rutas nuevas de negocio |
| `php artisan migrate:status --no-interaction` | 11 aplicadas; no migraciones nuevas |
| `node tests/browser-v4.mjs` | 490 registros; cero overflow y errores inesperados; nueve observaciones de rendimiento |
| `node tests/browser-v4-interactions.mjs` | 15 escenarios; cero errores de página |
| `node tests/browser-v4-accessibility.mjs` | 55 registros; cero hallazgos deterministas; nueve flags de revisión humana |
| Comandos de navegador V3 preservados | 174 registros responsive, 10 interacciones y 30 registros focalizados aprobados sobre V4 |
| `git diff --check` | Sin errores de whitespace |

Resultados de navegador: [matriz](../evidence/v4/desktop/browser-results.json), [interacciones](../evidence/v4/interactions/interaction-results.json), [accesibilidad](../evidence/v4/desktop/accessibility-results.json), [rendimiento](../evidence/v4/desktop/performance-results.json).

La matriz registra tres cancelaciones `net::ERR_ABORTED` del favicon SVG al reemplazar documentos. Se conservan separadas de errores inesperados y se verifica HTTP 200 y contenido SVG mediante petición directa. No se excluyen otros fallos de red. La primera ejecución se detuvo por estas cancelaciones; no se ocultó un recurso roto.

## Cobertura y regresiones

- `AcademicEvaluationTest`: fórmulas existentes; cierre transaccional; rechazo HTML/JSON de mediciones tras completar; timestamp y evento de cierre no se duplican; formulario retirado de sesiones completadas; protocolo conservado tras validación; notas escapadas.
- `ComparableAndReportTest`: CRUD y CSV existentes; unidad m² y área decimal conservadas tras error; distancia cero y precisión de superficie visibles.
- Se conservaron las pruebas de cartera activa, fórmula financiera, CSV, seis atributos IA, desconocidos, evidencia, permisos, último administrador, concurrencia, autenticación y traducciones. No se sustituyeron por capturas.
- Interacciones: diez escenarios V3 más SVG/favicon, menú de perfil con teclado, búsqueda combinada de usuario y rol, y dos carreras HTTP de confirmación IA. Si cambia un campo o la descripción durante la solicitud, se conserva la edición y se informa la confirmación histórica sin aplicar ni vincular valores obsoletos.

Tamaños V4: 360×800, 390×844, 430×932, 768×1024, 1024×768, 1366×768, 1440×900 y 1920×1080. Ambos roles y temas; ES en recorrido amplio, EN en muestra a 1440 y 390. Login, recuperación, restablecimiento de muestra, dashboard, cartera, crear/editar/detalle, comparable, reportes, evaluación/sesión, usuarios, auditoría y perfil. El analista recibe los 403 previstos en administración. La pantalla 419 se compiló; no se afirma un recorrido completo de expiración real de una sesión.

Evidencias en `desktop`, `mobile`, `tablet`, `dark`, `interactions`; recuperación visual V3 en `baseline-v3`. Los datos del conjunto local son sintéticos; los originales V3 permanecen versionados. Las comparaciones equivalentes de login/dashboard usan las capturas a 1440 y 390, no imágenes conceptuales.

Los comandos V3 se conservan; sus nuevas salidas se redirigen a `docs/evidence/v4/v3-regression` para no sobrescribir evidencias originales. Se adapta la apertura del menú para cerrar sesión y se espera reposo de red antes de reemplazar documentos. El favicon se verifica además directamente con HTTP 200/SVG y las cancelaciones opcionales de navegación se registran aparte, como en V4. Se mantienen todas las aserciones. Resultado final: 174 registros responsive, cero errores/overflow y cero cancelaciones; 10 interacciones aprobadas; 30 registros focalizados sin hallazgos.

## Integración fotográfica — QA complementario

- `node tests/browser-v4-photography.mjs` en servidor local aislado, con `ardila_property_test` verificada explícitamente: 43 comprobaciones, cero excepciones JavaScript o errores de página. Los escenarios cubren administrador y analista, vistas tabla/tarjetas y filtros preservados, ocho tamaños en claro/oscuro, imágenes locales, carga real de dos WebP desde navegador, rutas privadas, galería, navegación, diálogo ampliado, selección de portada, borrado y respuesta 404 posterior.
- Se capturaron las dos variantes del login; portada diurna, nocturna y móvil; cartera de tabla y tarjetas; formulario de carga; galería de inmueble y galería de demostración; y galería en los ocho tamaños. Archivos: [`evidence/v4/photography`](../evidence/v4/photography/).
- Se verificó después de QA que `property_images` contiene cero registros en ambas bases y que la base principal conserva sus ocho propiedades. Ninguna fotografía ilustrativa quedó asociada a los datos principales.
- La fuente del test se reconstruyó aislando `DB_URL` y `DB_DATABASE` por proceso; la primera configuración de servidor fue detenida cuando la navegación confirmó que apuntaba a la base principal. Esa tentativa fue de solo lectura y no realizó cargas. Las escrituras posteriores se hicieron solo en la base test y se limpiaron desde la interfaz bajo permisos.
- El WebP se vuelve a inspeccionar en PHP, pero el entorno no dispone de GD/Imagick para una decodificación completa del flujo. La optimización efectiva ocurre en el navegador; el hosting deberá ofrecer decodificación de imágenes del lado servidor antes de tratar cualquier archivo como salida optimizada/transformada por servidor.

## Límites

No se realizaron nuevas llamadas facturables a Gemini: dobles de red y HTTP fake preservan el contrato existente, no prueban disponibilidad actual del proveedor. No se fabricaron mediciones OE4, valoraciones, tasas de confianza ni tendencias. No se enviaron correos reales ni se crearon propiedades desde QA de navegador.

No se reconsultaron advisories externos en V4; los resultados V3 son históricos. No se probaron carga de producción, SMTP, backups, TLS, infraestructura, lectores de pantalla ni teléfonos físicos. [Accesibilidad](V4_ACCESSIBILITY_REPORT.md), [rendimiento](V4_PERFORMANCE_REPORT.md) y [criterios de salida](../V4_RELEASE_CHECKLIST.md) separan la evidencia local de la aceptación pendiente.
