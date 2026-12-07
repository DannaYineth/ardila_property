# Ardila Property — Sistema Web con IA para Análisis Inmobiliario On Market (Minneapolis 2026)

Plataforma web empresarial con **Inteligencia Artificial de alcance acotado** para centralizar el registro, organización, consulta y análisis de propiedades inmobiliarias **On Market** y sus **propiedades comparables** en Minneapolis (MN, EE. UU.), sustituyendo la gestión manual mediante hojas de cálculo compartidas.

- **Referencia académica:** Propuesta de Trabajo de Grado UTS — Código `65-2026-273`
- **Organización beneficiaria:** Ardila Property

---

## Tabla de Contenido

La continuidad V4 conserva el sistema existente y la dirección Editorial/Obsidian. Consulta [HANDOFF](docs/HANDOFF.md), la [experiencia V4](docs/design/V4_PRODUCT_EXPERIENCE.md), el [sistema de diseño](docs/design/V4_DESIGN_SYSTEM.md), los [resultados de pruebas](docs/testing/V4_TEST_REPORT.md) y los [criterios de salida](docs/V4_RELEASE_CHECKLIST.md). La validación local no constituye aprobación de producción; los documentos y evidencias V3 se conservan.

1. [Módulos Implementados](#módulos-implementados)
2. [Stack Tecnológico](#stack-tecnológico)
3. [Requisitos Previos](#requisitos-previos)
4. [Instalación Local](#instalación-local)
5. [Ejecución en Desarrollo y Producción](#ejecución-en-desarrollo-y-producción)
6. [Configuración de Inteligencia Artificial](#configuración-de-inteligencia-artificial)
7. [Pruebas, Formato y Calidad (CI)](#pruebas-formato-y-calidad-ci)
8. [Seguridad y Exclusiones Obligatorias](#seguridad-y-exclusiones-obligatorias)
9. [Flujo de Trabajo Git y Documentación](#flujo-de-trabajo-git-y-documentación)

---

## Módulos Implementados

1. **Autenticación, Perfil y RBAC:** Inicio/cierre de sesión, recuperación de contraseña, gestión de perfil y usuarios (`Administrador` / `Analista Inmobiliario`) con políticas (`PropertyPolicy`, `UserPolicy`).
2. **Dashboard Operativo:** Indicadores KPI y gráficos Chart.js alimentados en tiempo real desde MySQL 8.4.
3. **Propiedades On Market:** CRUD completo, precisión monetaria en USD (`DECIMAL(12,2)`), conversión automática `sq ft ↔ m²`, archivado lógico y **control de concurrencia optimista (`version`)**.
4. **Propiedades Comparables:** Relación `1:N` con tabla comparativa lado a lado y diferencias de precio (sin valoración automática de IA).
5. **Inteligencia Artificial (NLP):** Contrato intercambiable (`PropertyDescriptionExtractorInterface`) con proveedores **OpenAI**, **Gemini** y **Simulado** (etiquetado explícitamente), extracción estricta de 6 atributos, valores `null` para datos ausentes, limitación de tasa (*rate limiting*), vista previa editable y **confirmación humana obligatoria**.
6. **Seguimiento de Negociaciones:** Catálogo configurable de 7 estados e historial cronológico inmutable (`property_status_histories`).
7. **Consultas, Reportes e i18n (ES/EN):** Búsqueda, filtros multicriterio, paginación, cambio de idioma español/inglés y exportación CSV UTF-8 BOM.
8. **Auditoría:** Bitácora transversal inmutable (`audit_logs`) para eventos críticos del sistema.
9. **Evaluación Académica:** Registro de sesiones comparativas Manual vs. IA con cálculo automático de $E_{IA}$, $R_T$ y $R_E$.

---

## Stack Tecnológico

| Capa | Tecnología |
|---|---|
| **Backend** | PHP `>= 8.4` (`^8.3` en `composer.json`), Laravel `^13.17` |
| **Base de Datos** | MySQL `8.4` |
| **Frontend** | Blade, Tailwind CSS `4`, Alpine.js `3`, Chart.js `4`, Lucide Icons, Vite `8` |
| **Calidad y Pruebas** | PHPUnit `12`, Laravel Pint (PSR-12), GitHub Actions CI |

---

## Requisitos Previos

- **PHP** `>= 8.4` con extensiones `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
- **Composer** `>= 2.7`
- **MySQL** `8.4` activo en local
- **Node.js** `>= 20` y **npm** `>= 10`
- **Git** `>= 2.40`

---

## Instalación Local

1. **Clonar el repositorio:**

   ```bash
   git clone https://github.com/TU-USUARIO/TU-REPOSITORIO.git
   cd TU-REPOSITORIO
   ```

2. **Instalar dependencias de backend y frontend:**

   ```bash
   composer install
   npm install
   ```

3. **Configurar variables de entorno:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   En Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

4. **Crear las bases de datos en MySQL 8.4** (desarrollo y pruebas):

   ```sql
   CREATE DATABASE ardila_property CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE ardila_property_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

   Ajusta `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en tu archivo local `.env`.

5. **Ejecutar migraciones y datos sintéticos de demostración:**

   ```bash
   php artisan migrate --seed
   ```

   > Los datos sembrados en `DatabaseSeeder` son **100 % sintéticos** (solo desarrollo y pruebas):
   > - **Administrador:** `admin@ardilaproperty.test` / `Admin2026*`
   > - **Analista Inmobiliario:** `analista@ardilaproperty.test` / `Analista2026*`
   >
   > En entornos productivos nunca utilices credenciales de demostración.

6. **Compilar los assets del frontend:**

   ```bash
   npm run build
   ```

---

## Ejecución en Desarrollo y Producción

### Modo desarrollo

```bash
php artisan serve --host=127.0.0.1 --port=8000
npm run dev
```

O mediante el script combinado de Composer:

```bash
composer run dev
```

La aplicación quedará disponible en `http://127.0.0.1:8000`.

### Compilación optimizada para producción

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```

---

## Configuración de Inteligencia Artificial

El proveedor de extracción se controla mediante `.env` (nunca confirmes claves reales en Git):

```env
# Proveedores soportados: simulated | openai | gemini
AI_PROVIDER=simulated
AI_TIMEOUT=15
AI_RATE_LIMIT_PER_MINUTE=20

OPENAI_API_KEY=
OPENAI_MODEL=gpt-4o-mini

GEMINI_API_KEY=
GEMINI_MODEL=gemini-2.5-flash
```

- Por defecto `AI_PROVIDER=simulated` permite desarrollar y probar de forma determinística sin consumo de APIs externas, mostrando siempre la etiqueta explícita de modo simulado.
- Si el proveedor externo falla o excede el tiempo de espera, la plataforma registra el incidente y degrada de forma segura al registro manual.

---

## Pruebas, Formato y Calidad (CI)

```bash
# Suite de pruebas automatizadas (PHPUnit sobre ardila_property_test)
php artisan test --compact

# Revisión y corrección de formato PHP (Laravel Pint)
php vendor/bin/pint --dirty --format agent

# Compilación de producción del frontend (Vite)
npm run build
```

El arranque de pruebas rechaza configuración cacheada, entornos distintos de `testing` y conexiones que resuelvan fuera de `ardila_property_test`. Si una variable `DB_URL` heredada apunta a otra base, corríjala antes de probar; no desactive el bloqueo. Los scripts `tests/browser-v4*.mjs` admiten `ARDILA_QA_EVIDENCE_ROOT` para separar nuevas evidencias de rondas anteriores. El cierre local del 2026-12-04 y sus límites se registran en [V4_TEST_REPORT](docs/testing/V4_TEST_REPORT.md).

Cada `push` y `Pull Request` hacia `main` y `develop` ejecuta automáticamente el pipeline de GitHub Actions en [`.github/workflows/ci.yml`](.github/workflows/ci.yml), validando:
1. Pruebas automatizadas de Laravel (`php artisan test`) sobre MySQL 8.4.
2. Revisión de estilo de código (`vendor/bin/pint --test`).
3. Compilación de producción del frontend (`npm ci && npm run build`).

---

## Seguridad y Exclusiones Obligatorias

Por política obligatoria de seguridad y protección de datos:

- **Nunca** subir `.env`, `.env.testing` ni archivos de credenciales o llaves (`*.key`, `*.pem`).
- **Nunca** subir `F-DC-124.doc` (contiene datos personales y académicos).
- **Nunca** subir claves de OpenAI, claves de Gemini, contraseñas de MySQL, respaldos SQL/SQLite, logs sensibles ni datos reales de clientes.
- **Nunca** subir `vendor/` ni `node_modules/`.
- **Sí conservar** versionados `.env.example`, `composer.lock` y `package-lock.json`.

---

## Flujo de Trabajo Git y Documentación

- **Control de versiones:** [`docs/GIT_WORKFLOW.md`](docs/GIT_WORKFLOW.md)
- **Manuales:** [`docs/MANUAL_INSTALACION.md`](docs/MANUAL_INSTALACION.md), [`docs/MANUAL_USUARIO.md`](docs/MANUAL_USUARIO.md), [`docs/MANUAL_TECNICO.md`](docs/MANUAL_TECNICO.md), [`docs/MANUAL_DESPLIEGUE.md`](docs/MANUAL_DESPLIEGUE.md), [`docs/INTEGRACION_IA.md`](docs/INTEGRACION_IA.md)
- **Informes de cierre y QA:** [`docs/INFORME_FINAL_DESARROLLO.md`](docs/INFORME_FINAL_DESARROLLO.md), [`docs/INFORME_PRUEBAS.md`](docs/INFORME_PRUEBAS.md), [`docs/INFORME_SEGURIDAD.md`](docs/INFORME_SEGURIDAD.md), [`docs/INFORME_EVALUACION_IA.md`](docs/INFORME_EVALUACION_IA.md), [`docs/PROGRESO.md`](docs/PROGRESO.md)
- **Arquitectura, datos y análisis:** [`docs/ARQUITECTURA.md`](docs/ARQUITECTURA.md), [`docs/MODELO_DATOS.md`](docs/MODELO_DATOS.md), [`docs/DICCIONARIO_DATOS.md`](docs/DICCIONARIO_DATOS.md), [`docs/REQUERIMIENTOS.md`](docs/REQUERIMIENTOS.md), [`docs/REGLAS_NEGOCIO.md`](docs/REGLAS_NEGOCIO.md), [`docs/HISTORIAS_USUARIO.md`](docs/HISTORIAS_USUARIO.md), [`docs/CRITERIOS_ACEPTACION.md`](docs/CRITERIOS_ACEPTACION.md), [`docs/MATRIZ_TRAZABILIDAD.md`](docs/MATRIZ_TRAZABILIDAD.md), [`docs/DECISIONES_TECNICAS.md`](docs/DECISIONES_TECNICAS.md), [`docs/PLAN_DESARROLLO.md`](docs/PLAN_DESARROLLO.md)
- **Diagramas Mermaid y evidencias:** [`docs/diagrams/`](docs/diagrams/) y [`docs/evidence/`](docs/evidence/)
