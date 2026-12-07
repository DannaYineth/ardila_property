# Registro de Decisiones de Arquitectura (ADRs)

**Proyecto:** Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026  
**Organización beneficiaria:** Ardila Property  
**Referencia académica:** Propuesta UTS — Código `65-2026-273`  
**Versión:** 1.0  

---

## Resumen de ADRs

| Código | Decisión | Estado |
| :--- | :--- | :--- |
| **ADR-01** | Arquitectura monolítica modular en capas | Aceptado |
| **ADR-02** | Stack Laravel 12 + Blade + Tailwind CSS + Alpine.js + Vite | Aceptado |
| **ADR-03** | Base de datos MySQL 8.4 y tipos `DECIMAL(12,2)` para valores financieros | Aceptado |
| **ADR-04** | Comparables como entidad independiente vinculada por clave foránea (`FK`) | Aceptado |
| **ADR-05** | Patrón Strategy / Contract para el módulo de Inteligencia Artificial | Aceptado |
| **ADR-06** | Control de concurrencia optimista mediante columna `version` | Aceptado |
| **ADR-07** | Auditoría inmutable de operaciones y extracciones IA | Aceptado |
| **ADR-08** | Internacionalización bilingüe ES/EN y portabilidad de mercado | Aceptado |

---

## ADR-01: Arquitectura Monolítica Modular en Capas
- **Contexto:** Horizonte académico de 22 semanas, equipo reducido, alta necesidad de integridad transaccional y simplicidad de despliegue para Ardila Property.
- **Decisión:** Adoptar un monolito modular en capas sobre Laravel 12 (Presentación -> HTTP/Policies -> Servicios/Contratos -> Persistencia/Integraciones).
- **Alternativas descartadas:** Microservicios (sobrecarga operativa innecesaria); MVC plano sin capa de servicios (alto acoplamiento).
- **Consecuencias:** Despliegue simple, transacciones ACID locales y fronteras claras por dominio.

## ADR-02: Stack Laravel 12 + Blade + Tailwind CSS + Alpine.js + Vite
- **Contexto:** Herramienta operativa interna con tablas filtrables, formularios complejos, vista previa de extracción IA y gráficos KPI.
- **Decisión:** PHP 8.3+/8.4 + Laravel 12 + Blade + Tailwind CSS + Alpine.js + Vite + Lucide Icons + Chart.js.
- **Alternativas descartadas:** SPA React/Vue desacoplada (duplica validación, rutas y despliegue sin beneficio operativo para el alcance).
- **Consecuencias:** Alta productividad, seguridad CSRF/sesiones nativa y UI moderna reactiva con mínimo JavaScript.

## ADR-03: Base de Datos MySQL 8.4 y Tipos `DECIMAL(12,2)`
- **Contexto:** Cifras monetarias en USD (`listing_price`, `offer_price`, `arv`, `annual_taxes`, `debt_amount`) requieren precisión exacta.
- **Decisión:** MySQL 8.4 (`InnoDB`, `utf8mb4_unicode_ci`) con `DECIMAL(12,2)` para montos y `DECIMAL(10,2)` para áreas (`area_value`, `area_sqm`).
- **Alternativas descartadas:** `FLOAT`/`DOUBLE` (imprecisión binaria); NoSQL (pérdida de integridad referencial relacional).
- **Consecuencias:** Cero errores de redondeo financiero y soporte completo de FKs e índices.

## ADR-04: Comparables como Entidad Independiente Vinculada por FK
- **Contexto:** Las propiedades comparables son usualmente inmuebles ya vendidos externos usados como referencia de mercado, sin ciclo de negociación propio.
- **Decisión:** Tabla independiente `comparables` con `property_id` FK hacia `properties.id` (1:N).
- **Alternativas descartadas:** Autorrelación en `properties` (contamina métricas On Market y estados); columnas planas `comp1..comp3` (límite rígido).
- **Consecuencias:** Comparables ilimitados, cálculos limpios de diferencias y pureza en estadísticas de propiedades On Market.

## ADR-05: Patrón Strategy / Contract para Inteligencia Artificial
- **Contexto:** Necesidad de sustituir proveedor de IA sin modificar módulos principales y de operar de forma verificable sin API Key en desarrollo/pruebas.
- **Decisión:** Contrato `PropertyDescriptionExtractorInterface` con `OpenAiPropertyExtractor`, `GeminiPropertyExtractor` y `SimulatedPropertyExtractor` (etiquetado explícitamente como simulación) resueltos vía `AiServiceProvider` + `config/ai.php`.
- **Consecuencias:** Cero *vendor lock-in*, pruebas deterministas y degradación total al flujo manual si falla el proveedor.

## ADR-06: Control de Concurrencia Optimista (`version`)
- **Contexto:** En Excel/Google Drive, dos analistas sobrescribían cambios simultáneamente sin advertencia.
- **Decisión:** Columna `version INT UNSIGNED DEFAULT 1` en `properties` validada en cada actualización (`WHERE id = ? AND version = ?`).
- **Alternativas descartadas:** Bloqueo pesimista (locks huérfanos en sesiones largas); último en guardar gana (pérdida silenciosa).
- **Consecuencias:** Detección determinista de colisiones con advertencia clara al analista.

## ADR-07: Auditoría Inmutable y Trazabilidad IA
- **Contexto:** Rendición de cuentas sobre cambios de estado, ediciones relevantes y validación humana de extracciones IA.
- **Decisión:** Tablas `audit_logs`, `property_status_histories` y `ai_extractions` (con `extracted_payload` y `confirmed_payload` separados).
- **Consecuencias:** Trazabilidad completa y evidencia objetiva para auditoría y evaluación académica.

## ADR-08: Internacionalización Bilingüe ES/EN y Portabilidad
- **Contexto:** Anuncios en inglés de Minneapolis, equipo y sustentación académica en español, y adaptabilidad al mercado colombiano.
- **Decisión:** Localización nativa de Laravel (`lang/es`, `lang/en`) mediante `SetLocaleMiddleware` y soporte dual `sqft` / `sqm`.
- **Consecuencias:** Operación fluida bilingüe y rápida adaptación a otros mercados sin reescribir código.
