# Informe de Pruebas y Aseguramiento de Calidad (QA)

**Proyecto:** Sistema web Ardila Property (Propuesta UTS `65-2026-273`)

## 1. Pruebas Automatizadas (PHPUnit 12.5 sobre MySQL 8.4 `ardila_property_test`)
- **Resultado:** **16/16 pruebas aprobadas (100 %)** · **94 aserciones** · **0 fallos**.
- **Suites ejecutadas:**
  - `Tests\Unit\AreaConversionAndSchemaValidatorTest` (conversión `sqft <-> m²`, filtrado estricto de valoraciones/recomendaciones en `SchemaValidator`, preservación de `null` en campos ausentes).
  - `Tests\Feature\AuthAndAuthorizationTest` (redirección de invitados, login/logout, RBAC 403 para analistas en `/users` y `/audit-logs`, cambio de idioma ES/EN).
  - `Tests\Feature\PropertyWorkflowAndConcurrencyTest` (registro en USD `DECIMAL(12,2)`, historial inicial, conflicto de concurrencia optimista con `version`, transición de estado y archivado lógico).
  - `Tests\Feature\ComparableAndReportTest` (CRUD y desvinculación de comparables con FK, Dashboard real, exportación CSV UTF-8).
  - `Tests\Feature\AiExtractionWorkflowTest` (extracción simulada etiquetada, confirmación humana separada `extracted_payload` vs `confirmed_payload`, manejo HTTP 429/503 de OpenAI con registro `failed`).
  - `Tests\Feature\AcademicEvaluationTest` (cálculo exacto de $E_{IA}$, $R_T$ y $R_E$).

## 2. Calidad de Código (Laravel Pint)
- `./vendor/bin/pint --test`: **PASSED** (100 % conforme al estándar PSR-12 / Laravel).

## 3. Pruebas E2E en Navegador Real (Chrome Headless + Playwright Core)
Se recorrió la aplicación en vivo en `http://127.0.0.1:8000` verificando desktop (`1440x900`) y móvil (`390x844`):
- **Errores de consola JS:** `0` (se detectó y corrigió un error inicial de inicialización `null` en `x-model` de Alpine.js en `_form.blade.php`).
- **Errores de página / excepciones no capturadas:** `0`.
- **Peticiones HTTP fallidas (>= 400):** `0`.
- **Flujo IA E2E verificado:** Al pegar una descripción en inglés (`1,720 sq ft`, `3 bedrooms`, `2.5 baths`, `2-car detached garage`, `good condition`), el panel de vista previa mostró `MODO SIMULADO` y tras confirmación humana diligenció exactamente los 5 controles del formulario.

## 4. Evidencias Visuales Capturadas (`docs/evidence/`)
1. `01_login.png` — Pantalla de inicio de sesión corporativa.
2. `02_dashboard.png` — Dashboard con KPIs reales y gráficos Chart.js.
3. `03_properties_list.png` — Listado de propiedades On Market con filtros y precios USD.
4. `04_ai_extraction_preview.png` — Formulario de propiedad con vista previa editable de IA y badge `MODO SIMULADO`.
5. `05_property_detail_comparables.png` — Ficha de propiedad, seguimiento de negociación y tabla comparativa de comparables.
6. `06_reports.png` — Reportes de propiedades y extracciones IA con exportación CSV.
7. `07_evaluations.png` — Módulo 9 de evaluación académica comparativa.
8. `08_users.png` — Gestión de usuarios y roles (Administrador).
9. `09_audit_logs.png` — Bitácora inmutable de auditoría.
10. `10_mobile_dashboard.png` — Verificación responsive en viewport móvil (`390x844`).
