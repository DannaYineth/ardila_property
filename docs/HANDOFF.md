# Ardila Property — continuidad V4

## Cierre local · 2026-12-04

Se completó la revisión local en `feature/product-experience-v4`, conservando los cambios previos y sin commit, push, merge ni despliegue. Última suite: **74 pruebas / 2.113 aserciones**. Build, Pint, Blade, plataforma y auditorías Composer/npm aprobados. Continúan pendientes las validaciones humanas y operativas de [criterios de salida](V4_RELEASE_CHECKLIST.md).

Las tarjetas sin portada muestran una referencia fotográfica de la biblioteca local, con etiqueta y aclaración visibles; no se registra ni se presenta como fotografía del inmueble. La ficha conserva sus fotos propias y placeholder cuando faltan. La galería permite reintentar una imagen fallida y bloquea su ampliación hasta recuperarla. `tests/TestCase.php` rechaza entornos distintos de testing, caché de configuración y conexiones que resuelvan fuera de `ardila_property_test` antes de preparar las pruebas.

Las nuevas evidencias están en `docs/evidence/v4/finalization-2026-12-04`; los cuatro comandos V4 admiten `ARDILA_QA_EVIDENCE_ROOT` para conservar rondas anteriores. En este cierre hubo 490 registros responsive; el QA fotográfico fue de solo lectura (40 comprobaciones), más 15 interacciones y 55 registros focalizados de accesibilidad. No se repitió la fixture de cargas privadas de la ronda anterior ni se consumió Gemini. Revisar [informe actualizado](testing/V4_TEST_REPORT.md).

## Estado V4 · 2026-12-03

Rama `feature/product-experience-v4`. V3 protegida mediante commit local **`ffddef1`**, después de verificar 62 pruebas / 1.740 aserciones, build, Pint, plataforma y navegador. No hubo push, merge ni despliegue. Los cambios V4 permanecen disponibles para revisión local. Revisar siempre `git status --short --branch` antes de continuar.

V4 conserva la arquitectura y los flujos V3. Cambios: SVG original y componente `x-ui.brand` (propuesta gráfica, no identidad corporativa validada); navegación con nombres/estado activo/tooltips y menú de perfil; autenticación con feedback y layout de errores compartido; alta de usuarios mediante drawer nativo y controles para búsqueda/rol que el backend ya soportaba; revisión IA protegida frente a ediciones durante confirmación; unidad/precisión/distancia cero en comparables; filtros globales de reportes y reflow de importes; protocolo/notas/fórmulas de evaluación y cierre transaccional que rechaza mediciones posteriores. Cierre repetido no altera fecha ni duplica auditoría.

Resultado local final: **65 pruebas / 1.873 aserciones**; matriz V4 **490 registros** sin overflow/errores inesperados; **15 interacciones**; **55 registros de accesibilidad focalizada** sin hallazgos deterministas y nueve flags de breadcrumbs para revisión humana. Build, Pint, Blade y requisitos de plataforma aprobados. Tres abortos opcionales del favicon al navegar se registran aparte y su recurso se verifica con HTTP 200. Ver [pruebas](testing/V4_TEST_REPORT.md), [accesibilidad](testing/V4_ACCESSIBILITY_REPORT.md), [rendimiento](testing/V4_PERFORMANCE_REPORT.md) y [checklist](V4_RELEASE_CHECKLIST.md).

MySQL estaba detenido. Se recuperó la instancia existente: binario `C:/Program Files/MySQL/MySQL Server 8.4/bin/mysqld.exe`, datadir **`C:/Users/ESSA18/AppData/Local/ardila-mysql-data`**, bind `127.0.0.1`, puerto 3306, mysqlx desactivado. No inicializarla ni sembrarla. Incluye las bases principal y `ardila_property_test`; esta última es la única para `RefreshDatabase`. No hay caché de configuración. El servidor PHP de esta sesión está en `http://127.0.0.1:8000`; comprobar puertos/procesos antes de iniciar otro. PHP avisa extensiones duplicadas; no se modificó su instalación global.

Comandos actuales de navegador: `node tests/browser-v4.mjs`, `node tests/browser-v4-interactions.mjs`, `node tests/browser-v4-accessibility.mjs`. Las suites V3 siguen existiendo, adaptadas al menú de perfil; escriben nuevas evidencias en `docs/evidence/v4/v3-regression` para conservar las capturas originales. La recuperación visual previa V4 está en `docs/evidence/v4/baseline-v3`. Nuevas evidencias por tamaño/tema en `docs/evidence/v4/{desktop,mobile,tablet,dark,interactions}`.

Decisiones y skills: [experiencia V4](design/V4_PRODUCT_EXPERIENCE.md), [sistema V4](design/V4_DESIGN_SYSTEM.md). No instalar skills existentes. `testing-best-practices` no se encontró en las dos ubicaciones indicadas; se conservaron las convenciones PHPUnit y se extendieron suites existentes. AccessLint no está disponible; no se atribuye ejecución de su motor/diff. El cargador de Impeccable falló por permisos de caché y se usó el contexto del proyecto. No se añadieron librerías ni servicios.

Pendiente humano/operativo: aceptación de analistas y de la identidad propuesta, evaluación OE4 con casos de referencia reales, lector de pantalla, zoom real, móviles físicos, pruebas de carga, SMTP, TLS, backups/restauración y seguridad de infraestructura. No hay nuevas llamadas facturables a Gemini; el contrato se verificó con dobles, sin cambiar proveedor/modelo. No declarar producción ni exactitud académica a partir de QA local. Kanban, búsqueda global, notificaciones y nuevas exportaciones académicas siguen como opciones complementarias, sin controles ficticios.

---

## Registro anterior V3

Fecha: 2026-12-02. Propuesta UTS: 65-2026-273. Validación local, sin declaración de producción.

## Estado y recuperación

Se continuó el proyecto existente desde `8dcb294`, conservando los cambios de Antigravity. Se creó `feature/product-design-v3`. Durante la sesión se observó un commit externo `e7b1ecd` y su merge `a4d57c8` en `main`; este agente no ejecutó esos commits, merges ni publicaciones. Los ajustes finales se mantienen en `feature/product-design-v3`, sin descartar el merge de `main`.

Antes de continuar ejecutar `git status --short --branch` y `git log --oneline -5`: el usuario puede trabajar desde otra herramienta en el mismo directorio. No reconstruir el proyecto ni revertir cambios ajenos. No ejecutar pruebas concurrentes sobre la misma base de datos.

## Arquitectura y directorios

PHP 8.6.0, Laravel 13.45.0, MySQL, Blade, Tailwind 4, Alpine 3, Chart.js 4, Lucide y Vite. Confirmar versiones mediante `composer.cmd show --direct` y los manifiestos instalados antes de utilizar APIs nuevas.

- `app/Models`: dominio y consultas reutilizables; `Property::activePortfolio()` y diferencias financieras.
- `app/Services/Property`: operaciones transaccionales, concurrencia optimista y archivo lógico.
- `app/Services/AI`: adaptadores existentes, orquestador, esquema de seis atributos y `ListingEvidenceGuard`.
- `app/Policies`, `app/Http/Middleware`: roles, permisos y rechazo de cuentas inactivas.
- `resources/views/components/ui`: componentes Blade, incluidos paginación, botones, badges y notificaciones.
- `resources/css/app.css`, `resources/js/app.js`: sistema único de temas, movimiento y navegación.
- `lang`: presentación ES/EN, incluidos archivos PHP de paginación.
- `tests/Feature`: regresiones de cartera, reportes, IA, seguridad, traducciones y flujos existentes.
- `tests/browser-v3*.mjs`: pruebas reales con Chrome mediante Playwright Core ya instalado.
- `docs/design`, `docs/testing`, `docs/evidence/v3`: decisiones, resultados y evidencias.

## Reglas que deben conservarse

1. Cartera activa excluye cerradas, descartadas, archivadas y eliminaciones lógicas. Total histórico y cartera activa son indicadores distintos. ARV activo se suma desde el mismo scope.
2. ARV es una estimación manual del analista. Diferencia porcentual: `(ARV - precio publicado) / precio publicado × 100`; no depende de la oferta. Si falta ARV o el denominador es cero, el porcentaje queda sin dato. No llamarlo ROI ni rentabilidad.
3. Extracciones reales y simuladas se cuentan separadamente. Latencia real excluye simulaciones y queda sin dato cuando no hay mediciones. Proveedores históricos proceden de cada extracción/evento, no de la configuración actual.
4. IA solo gestiona `area_value`, `area_unit`, `bedrooms`, `bathrooms`, `garage`, `property_condition`. Ningún campo financiero se aplica automáticamente. Confirmación humana y selección de campos son obligatorias.
5. La condición de una cocina, habitación, porche u otra parte no determina la condición general. Evidencia contradictoria o vocabulario no reconocido se conserva como desconocido para revisión. Este guard conservador no prueba exactitud universal ni inmunidad absoluta a prompt injection.
6. Una confirmación HTTP fallida conserva la vista previa y los valores previos. Vincular una extracción nueva exige propiedad del usuario, estado confirmado y ausencia de vínculo previo.
7. No desactivar ni degradar al último administrador activo. La comprobación se realiza bajo transacción y bloqueo del rol. Las cuentas desactivadas pierden acceso en su siguiente petición.
8. Auditoría original inmutable. Su representación es legible y sus metadatos aparecen en un diálogo autorizado. Soportar nombres de recurso históricos abreviados y FQCN.
9. Formularios conservan `old()`, resumen de errores, labels, revisión humana y versión de concurrencia. Los cambios de sección no eliminan datos.
10. CSV neutraliza texto con prefijos de fórmula. Resúmenes, distribución y exportación respetan filtros reales.

## Dirección visual

Editorial Private Brokerage en claro y Obsidian Precision Terminal en oscuro. Georgia para títulos de menor condensación; Plus Jakarta Sans para operación y cifras tabulares. Las fuentes operativas se sirven localmente mediante el soporte `@fonts` del Vite instalado. No añadir React, otro sistema de tokens ni dependencias para reproducir ejemplos de skills.

Consultar [V3_DESIGN_SYSTEM.md](design/V3_DESIGN_SYSTEM.md). La ilustración geométrica del login es original y no representa un inmueble ofrecido.

## Comandos

```powershell
composer.cmd show --direct
php artisan route:list --except-vendor
php artisan test --compact
php vendor/bin/pint --dirty --format agent
php vendor/bin/pint --test
composer.cmd check-platform-reqs
npm.cmd run build
node tests/browser-v3.mjs after
node tests/browser-v3-interactions.mjs
node tests/browser-v3-accessibility.mjs
composer.cmd audit --format=json
npm.cmd audit --json
npx.cmd skills list -g
```

Usar `.cmd` evita la política de ejecución que bloquea algunos shims `.ps1`. `phpunit.xml` apunta a `ardila_property_test`, no a la base principal. Antes de pruebas destructivas verificar que no exista una caché de configuración que cambie esa conexión. Ejecutar cada suite de BD secuencialmente; `RefreshDatabase` en dos procesos produce conflictos de DDL.

El servidor existente se encontró en `127.0.0.1:8000` y se conservó. Identificar el proceso del puerto antes de iniciarlo de nuevo. Las pruebas de navegador usan cuentas sintéticas del seeder, no registran propiedades y sustituyen las respuestas IA en la prueba de interacción. No ejecutar el seeder sobre la base principal para preparar QA.

## Evidencias y límites

Último cierre local: 62 pruebas PHPUnit y 1.740 aserciones aprobadas; 174 comprobaciones responsive sin overflow ni errores inesperados; 10 escenarios de interacción aprobados y 30 registros de accesibilidad focalizada sin hallazgos dentro de su alcance. Pint, build y requisitos de plataforma aprobados. Consultar el informe para límites y comandos reproducibles.

Resultados verificables: [V3_TEST_REPORT.md](testing/V3_TEST_REPORT.md). Contexto: [V3_AUDIT.md](design/V3_AUDIT.md), [V3_REDESIGN_REPORT.md](design/V3_REDESIGN_REPORT.md).

Se preservan `docs/evidence` y `docs/design/evidence-after`. `v3/before` es una referencia visual tomada cuando parte del P0 backend ya estaba corregido; no presentarla como una línea base funcional intacta. `v3/after`, `v3/mobile` y `v3/dark` contienen capturas reales.

Quedan verificaciones humanas: lector de pantalla, teléfono físico, aceptación del analista y evaluación académica con casos de referencia reales. No se ejecutaron carga de producción, despliegue, recuperación de backups, entrega real de correo ni una nueva llamada facturable a Gemini. Las pruebas de Gemini usan HTTP fake y preservan el modelo configurado. No convertir estas limitaciones en aprobaciones ficticias.

## Skills e instrucciones

Leer `AGENTS.md` y, si aparece `.ai/rules`, su índice y reglas aplicables antes de editar. El inventario global se obtuvo con `npx.cmd skills list -g`; no se reinstalaron skills. Sus ubicaciones son `C:/Users/ESSA18/.agents/skills` y `C:/Users/ESSA18/.gemini/config/skills`.

Se consultaron las cinco skills creativas solicitadas y las de ingeniería, QA y accesibilidad pertinentes; el registro exacto está en la auditoría V3. Las prescripciones de sitios promocionales se adaptan a una aplicación operativa existente. No crear propuestas visuales nuevas ni añadir efectos que dificulten analizar datos.

## Restricciones

No imprimir `.env`, claves, credenciales, cookies ni datos académicos privados. `F-DC-124.doc` permanece excluido de Git. No usar `reset --hard`, `clean -fd`, force push, `migrate:fresh`, `migrate:reset` o `db:wipe` contra la base principal. No actualizar dependencias, modificar infraestructura, publicar ni enviar información externa sin autorización. Antes de cualquier commit revisar exclusiones y capturas; este cierre no realiza commits ni publicaciones.

## Continuidad fotográfica V4 — 2026-12-03

La rama activa es `feature/product-experience-v4`; conservar todos los cambios rastreados y nuevos. El estado V4 ya integra 16 fotografías locales WebP de Pexels con autores, URLs y licencia en [ASSET_REGISTRY](design/ASSET_REGISTRY.md), más tres SVG originales para placeholder y estados vacíos. No asocies imágenes de demostración a propiedades reales. El dashboard alterna entre fotos reales de Minneapolis para tema claro/oscuro; el login ofrece dos fotografías arquitectónicas.

`property_images` es una migración aditiva ya aplicada localmente a `ardila_property` y `ardila_property_test`. La carga guarda archivos WebP en Laravel Storage privado; `PropertyImageService` mantiene portada y orden, registra fuente/derechos/ilustrativa y conserva la auditoría. Para QA visual de escritura, la variable `ARDILA_PHOTO_QA_WRITE=ardila_property_test` exige servidor no principal, fixture e ID expresos. No uses el servidor `8000` para cargas. En PowerShell una variable de `DB_URL` vacía puede volver al valor de `.env`; fija en su lugar la URL `mysql://root@127.0.0.1:3306/ardila_property_test`, comprueba la configuración resuelta y confirma el aislamiento antes de arrancar servidor/probar. La instancia temporal de QA usó el puerto 8001 con URL explícita, limpió las cargas y acabó con cero registros de imágenes en ambas bases.

El QA fotográfico actual produjo 43 comprobaciones sin errores de página; capturas en [evidence/v4/photography](evidence/v4/photography/) y resultados en `photography-results.json`. La suite PHP registró 71 pruebas/2.101 aserciones. Consulta [V4_TEST_REPORT](testing/V4_TEST_REPORT.md) y la limitación del saneador: en este equipo no existe GD/Imagick para decodificar completamente píxeles; la transformación WebP se hace en el navegador.
