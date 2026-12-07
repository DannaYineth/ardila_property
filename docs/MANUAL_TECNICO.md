# Manual Técnico — Sistema Web Ardila Property

**Stack implementado y verificado:**
- **PHP:** 8.6.0 (compatible con PHP >= 8.3)
- **Framework:** Laravel 13.45.0
- **Composer:** 2.11.3
- **Base de datos:** MySQL 8.4.9 (`InnoDB`, `utf8mb4_unicode_ci`)
- **Frontend:** Laravel Blade, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js 3, Chart.js 4, Lucide Icons, Vite 8.4.1
- **Pruebas y Calidad:** PHPUnit 12.5.45, Laravel Pint 1.32.3, Playwright Core (Chrome Headless E2E)

---

## 1. Estructura Principal del Código
- `app/Contracts/AI/PropertyDescriptionExtractorInterface.php`: Contrato desacoplado de extracción IA.
- `app/Services/AI/`:
  - `ExtractedPropertyData.php`: DTO inmutable de los 6 campos permitidos + conversión `area_sqm`.
  - `SchemaValidator.php`: Valida tipos/rangos y descarta cualquier campo no autorizado (ej. valoraciones).
  - `OpenAiPropertyExtractor.php` y `GeminiPropertyExtractor.php`: Adaptadores reales vía Laravel HTTP Client.
  - `SimulatedPropertyExtractor.php`: Extractor determinista etiquetado explícitamente para desarrollo/pruebas.
  - `PropertyExtractionOrchestrator.php`: Orquesta extracción, latencia, persistencia de `AiExtraction` y confirmación humana.
- `app/Services/Property/`: `PropertyService.php` (transacciones ACID, concurrencia optimista `version`, historial de estados) y `ComparableService.php`.
- `app/Services/Audit/AuditLoggerService.php`: Registro transversal en `audit_logs`.
- `app/Services/Evaluation/AcademicEvaluationService.php`: Cálculo matemático de $E_{IA}$, $R_T$ y $R_E$.
- `app/Services/Reports/ReportExportService.php`: Generación de CSV UTF-8 BOM.
- `app/Policies/`: `PropertyPolicy.php`, `UserPolicy.php` + Gates en `AppServiceProvider.php`.
- `app/Http/Middleware/SetLocaleMiddleware.php`: Localización ES/EN.

## 2. Convenciones Técnicas
- **Precisión financiera:** Todos los campos monetarios usan `DECIMAL(12,2)` en USD y casts `decimal:2`.
- **Conversión de área:** `Property::SQFT_TO_SQM = 0.09290304`, conservando `area_value`, `area_unit` y `area_sqm`.
- **Concurrencia optimista:** `UPDATE properties SET ..., version = version + 1 WHERE id = ? AND version = ?`. Si 0 filas resultan afectadas, se lanza `ConcurrencyConflictException`.
- **Estilo de código:** Verificado con `./vendor/bin/pint --test` (PSR-12 / Laravel preset).

## 3. Comandos de Desarrollo y Pruebas
```powershell
# Migraciones y datos sintéticos de demostración
php artisan migrate:fresh --seed

# Compilación de assets frontend
npm run build

# Ejecutar pruebas automatizadas (MySQL ardila_property_test)
php artisan test

# Verificar formato de código
.\vendor\bin\pint --test

# Levantar servidor local
php artisan serve --host=127.0.0.1 --port=8000
```
