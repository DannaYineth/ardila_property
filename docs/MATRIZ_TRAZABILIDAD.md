# Matriz de Trazabilidad de Requerimientos (RTM)

| Campo | Detalle |
|---|---|
| **Proyecto** | Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026 |
| **Código de Propuesta** | `65-2026-273` (UTS — FCNI / GRUPO GRIIS) |
| **Empresa Caso de Aplicación** | Ardila Property (Minneapolis, EE. UU.) |
| **Versión** | 1.0 |

---

## 1. Objetivos Específicos de Referencia (`F-DC-124.doc`)

| Código | Objetivo Específico |
|---|---|
| **OE-1** | Diagnosticar las falencias de organización y confiabilidad en el registro actual de propiedades On Market en Ardila Property. |
| **OE-2** | Diseñar un modelo de datos y la arquitectura del sistema web para estructurar un prototipo funcional con módulo de IA. |
| **OE-3** | Integrar una API de inteligencia artificial existente mediante NLP para estructurar y organizar los datos extraídos de descripciones de viviendas. |
| **OE-4** | Evaluar el desempeño del prototipo comparando la confiabilidad y tiempo frente al registro manual en hojas de cálculo (% campos correctamente extraídos y reducción de errores). |

---

## 2. Matriz Completa de Trazabilidad

La tabla siguiente conserva la planificación original y sus nombres de pruebas previstos. Su columna «Pendiente» no describe el estado de implementación V4; consultar la actualización verificable de la sección 3. No confundir verificación técnica local con aceptación académica o empresarial.

| OE | Requerimiento | Origen | Historia | Reglas | Módulo | Entidades BD | Pruebas Previstas | Estado |
|---|---|---|---|---|---|---|---|---|
| OE-1, OE-2 | **RF-01** Autenticación y sesión | `F-DC-124` | HU-01 | RN-16 | M1 | `users`, `audit_logs` | `AuthTest` | Pendiente |
| OE-1, OE-4 | **RF-02** Cumplimiento ético Ley 1581 | `F-DC-124` | HU-02 | RN-16, RN-17 | M1, M9 | `users`, `evaluation_sessions` | Revisión ética/seguridad | Pendiente |
| OE-1, OE-2 | **RF-03** Registro de propiedades On Market | `F-DC-124` | HU-05 | RN-07..RN-12 | M3 | `properties`, `audit_logs` | `PropertyCrudTest` | Pendiente |
| OE-1, OE-2 | **RF-04** Concurrencia optimista | `F-DC-124` | HU-06 | RN-13 | M3 | `properties.version` | `PropertyConcurrencyTest` | Pendiente |
| OE-1, OE-2 | **RF-05** Detalle y archivado lógico | `F-DC-124` | HU-07 | RN-14 | M3 | `properties.deleted_at` | `PropertyCrudTest` | Pendiente |
| OE-1, OE-2 | **RF-06** CRUD de comparables | `F-DC-124` | HU-08 | RN-11 | M4 | `comparables`, `properties` | `ComparableTest` | Pendiente |
| OE-2 | **RF-07** Vista comparativa lado a lado | `F-DC-124` | HU-09 | RN-02, RN-11 | M4 | `properties`, `comparables` | `ComparableTest` | Pendiente |
| OE-3 | **RF-08** Extracción IA (6 campos NLP) | `F-DC-124` | HU-10 | RN-01..RN-03, RN-06 | M5 | `ai_extractions` | `AiExtractionTest` | Pendiente |
| OE-3 | **RF-09** Revisión humana obligatoria | `F-DC-124` | HU-11 | RN-04, RN-05 | M5 | `ai_extractions`, `properties` | `AiExtractionTest` | Pendiente |
| OE-3 | **RF-10** Manejo `null` y fallback manual | `F-DC-124` | HU-12 | RN-03 | M5 | `ai_extractions` | `AiExtractionTest` | Pendiente |
| OE-1, OE-2 | **RF-11** Búsqueda y filtrado multicriterio | `F-DC-124` | HU-14 | RN-11 | M7 | `properties` | `PropertyFilterTest` | Pendiente |
| OE-2 | **RF-12** Ordenamiento y paginación | `F-DC-124` | HU-14 | — | M7 | `properties` | `PropertyFilterTest` | Pendiente |
| OE-1, OE-2 | **RF-13** Gestión de estado de negociación | `F-DC-124` | HU-13 | RN-13, RN-15 | M6 | `properties`, `negotiation_statuses` | `NegotiationStatusTest` | Pendiente |
| OE-1, OE-2 | **RF-14** Historial inmutable y auditoría | `F-DC-124` | HU-13, HU-17 | RN-15 | M6, M8 | `property_status_histories`, `audit_logs` | `AuditLogTest` | Pendiente |
| OE-4 | **RF-15** Sesiones comparativas Manual vs. IA | `F-DC-124` | HU-18 | RN-17, RN-18 | M9 | `evaluation_sessions`, `evaluation_results` | `AcademicEvaluationTest` | Pendiente |
| OE-4 | **RF-16** Cálculo métricas antes/después | `F-DC-124` | HU-18 | RN-18 | M9 | `evaluation_results` | `AcademicEvaluationTest` | Pendiente |
| OE-2 | **RF-17** Roles Admin / Analista (RBAC) | `Complementaria` *(validar)* | HU-03 | RN-16 | M1 | `roles`, `users` | `AuthorizationTest` | Pendiente |
| OE-2 | **RF-18** Catálogo de 7 estados | `Complementaria` *(validar)* | HU-13 | RN-15 | M6 | `negotiation_statuses` | `NegotiationStatusTest` | Pendiente |
| OE-2 | **RF-19** Dashboard con KPIs reales | `Complementaria` | HU-04 | — | M2 | `properties`, `comparables`, `ai_extractions` | `DashboardTest` | Pendiente |
| OE-2, OE-4 | **RF-20** Reportes y exportación CSV | `Complementaria` | HU-15 | RN-07 | M7 | `properties`, `ai_extractions` | `ReportExportTest` | Pendiente |
| OE-2, OE-3 | **RF-21** Conversión `sq ft <-> m²` | `Complementaria` | HU-05 | RN-10 | M3, M4 | `properties`, `comparables` | `AreaConversionUnitTest` | Pendiente |
| OE-2 | **RF-22** Internacionalización ES/EN | `Complementaria` | HU-16 | — | M7 | `users.locale` | `LocaleSwitchTest` | Pendiente |

## 3. Evidencia de implementación V4 · 2026-12-03

| Requerimientos | Evidencia ejecutada actual | Estado comprobado |
|---|---|---|
| RF-01, RF-17 | `AuthAndAuthorizationTest`, `AccountSecurityV3Test`, `UserProfileAndGeminiAiTest`; navegador con ambos roles | Implementación verificada localmente; aceptación operativa pendiente |
| RF-03, RF-04, RF-05, RF-13, RF-14, RF-18 | `PropertyWorkflowAndConcurrencyTest`; historial y detalle en navegador | Registro, concurrencia y ciclo de estados cubiertos; catálogo requiere aceptación empresarial |
| RF-06, RF-07, RF-21 | `ComparableAndReportTest`, `AreaConversionAndSchemaValidatorTest`; tabla comparativa en navegador | CRUD y conversión cubiertos; V4 verifica también unidad tras error, decimales y distancia cero |
| RF-08, RF-09, RF-10 | `AiExtractionWorkflowTest`, `AiConfirmationV3Test`, `AiSemanticsV3Test`, `UserProfileAndGeminiAiTest`; carreras HTTP de navegador | Contrato de seis atributos y revisión humana cubiertos con dobles; sin nueva medición real de exactitud Gemini |
| RF-11, RF-12, RF-19, RF-20 | `PortfolioReportingTest`, `ComparableAndReportTest`; filtros, roles y CSV | Cálculos y exportación verificados con datos de prueba; sin tendencias inventadas |
| RF-15, RF-16 | `AcademicEvaluationTest`; protocolo, notas y fórmulas en UI | Flujo y fórmulas implementados; cierre protege mediciones. Evaluación OE4 real pendiente del evaluador |
| RF-22 | `TranslationsV3Test`; muestra ES/EN y temas en navegador | Paridad de catálogos y localización cubiertas; revisión lingüística empresarial pendiente |
| RF-02 | Exclusiones Git, datos sintéticos y controles de acceso inspeccionados | Revisión ética/legal y aceptación humana pendientes; no acreditadas por tests |

Resultado agregado y límites: [V4_TEST_REPORT](testing/V4_TEST_REPORT.md). Los requerimientos complementarios conservan su clasificación original. No se marca el cumplimiento de RNF de disponibilidad, p95 o exactitud académica a partir de pruebas de laboratorio.
