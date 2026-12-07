# Documento de Arquitectura de Software (SAD)

> Continuidad V4, 2026-12-03: este documento conserva el diseño original, que menciona Laravel 12. La implementación instalada y verificada utiliza **Laravel 13.45.0 y PHP 8.6.0**; no se realizó una migración de stack en V4. Para APIs, versiones y comandos actuales prevalecen los paquetes instalados y [HANDOFF](HANDOFF.md). Las metas de disponibilidad, exactitud y p95 aquí descritas son objetivos, no resultados medidos de producción.

**Proyecto:** Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026  
**Organización beneficiaria:** Ardila Property  
**Referencia académica:** Propuesta de Desarrollo Tecnológico UTS — Código `65-2026-273`  
**Versión:** 1.0  
**Estado:** Aprobado para implementación  

---

## Tabla de Contenido

1. [Visión General y Contexto del Negocio](#1-visión-general-y-contexto-del-negocio)
2. [Atributos de Calidad y Requisitos No Funcionales](#2-atributos-de-calidad-y-requisitos-no-funcionales)
3. [Estilo Arquitectónico: Monolito Modular en Capas](#3-estilo-arquitectónico-monolito-modular-en-capas)
4. [Stack Tecnológico](#4-stack-tecnológico)
5. [Estructura de Carpetas en Laravel 12](#5-estructura-de-carpetas-en-laravel-12)
6. [Aplicación de Principios SOLID](#6-aplicación-de-principios-solid)
7. [Arquitectura del Módulo de Inteligencia Artificial](#7-arquitectura-del-módulo-de-inteligencia-artificial)
8. [Arquitectura de Seguridad y Protección de Datos](#8-arquitectura-de-seguridad-y-protección-de-datos)
9. [Control de Concurrencia y Transaccionalidad](#9-control-de-concurrencia-y-transaccionalidad)
10. [Estrategia de Despliegue, Respaldos y Recuperación](#10-estrategia-de-despliegue-respaldos-y-recuperación)
11. [Referencias a Diagramas y ADRs](#11-referencias-a-diagramas-y-adrs)

---

## 1. Visión General y Contexto del Negocio

Ardila Property evalúa diariamente propiedades inmobiliarias **On Market** en Minneapolis (EE. UU.) como oportunidades de compra, venta o renta. El proceso operativo actual depende de hojas de cálculo de Excel compartidas en Google Drive, donde múltiples analistas transcriben manualmente atributos financieros (precio de lista, oferta, *After Repair Value* — ARV, impuestos/taxas, deuda y estado de negociación), características físicas leídas de descripciones textuales y propiedades comparables.

Esta arquitectura resuelve tres problemas estructurales identificados en la propuesta `65-2026-273`:

1. **Pérdida y sobrescritura de información:** La edición simultánea sin control en hojas compartidas genera conflictos silenciosos y pérdida de trazabilidad.
2. **Desorganización estructural:** La ausencia de un modelo relacional impide vincular de manera confiable cada propiedad On Market con sus comparables y filtrar oportunamente las propiedades que avanzan a contacto y oferta.
3. **Transcripción manual lenta y propensa a errores:** La lectura manual de descripciones textuales de anuncios inmobiliarios introduce errores de digitación y consume tiempo crítico del analista.

### Alcance del Componente de Inteligencia Artificial

La Inteligencia Artificial tiene un **alcance estrictamente acotado a la extracción y estructuración de información textual** (área en m² / pies cuadrados, dormitorios, baños, garaje y condición general del inmueble) a partir de la descripción del anuncio. **La IA no realiza valoración financiera, no decide ofertas ni persiste datos sin confirmación humana previa.**

---

## 2. Atributos de Calidad y Requisitos No Funcionales

| Atributo | Objetivo Medible | Mecanismo Arquitectónico |
| :--- | :--- | :--- |
| **Confiabilidad e Integridad** | 0 sobrescrituras silenciosas en edición concurrente; 100 % de integridad referencial entre propiedades y comparables. | MySQL 8.4 con claves foráneas (`FK`), transacciones ACID y *optimistic locking* mediante columna `version`. |
| **Precisión de Extracción IA** | >= 85 % de campos correctamente extraídos en descripciones estándar de anuncios On Market, con validación humana obligatoria. | Prompts deterministas con salida JSON estricta (`temperature` baja), validación de esquema en servidor y vista previa editable. |
| **Disponibilidad** | >= 99,0 % en horario operativo de análisis; degradación elegante si la API de IA externa falla. | El registro manual opera de forma 100 % independiente de la API de IA; timeouts estrictos y fallback controlado. |
| **Rendimiento** | Tiempo de respuesta < 400 ms (p95) en consultas y filtros CRUD; < 6 s (p95) en extracción IA externa. | Índices compuestos en MySQL 8.4, paginación en servidor, *eager loading* en Eloquent y caché de catálogos. |
| **Seguridad** | Control de acceso basado en roles (RBAC), protección OWASP Top 10 y cumplimiento de Ley 1581 de 2012. | Laravel Policies/Gates, sesiones cifradas, protección CSRF/XSS, validación en Form Requests, auditoría inmutable y secretos en `.env`. |
| **Mantenibilidad y Portabilidad** | Cambio de proveedor de IA sin modificar controladores ni vistas; adaptación viable al mercado colombiano. | Patrón Strategy/Contract (`PropertyDescriptionExtractorInterface`), monolito modular y localización bilingüe ES/EN. |
| **Eficiencia de Costos** | Costo operativo marginal por extracción < USD $0,001; entorno de desarrollo sin costo de API. | Selección de modelos ligeros (GPT-4o-mini / Gemini 2.5 Flash) y `SimulatedPropertyExtractor` para desarrollo y pruebas automatizadas. |

---

## 3. Estilo Arquitectónico: Monolito Modular en Capas

El sistema adopta una arquitectura de **Monolito Modular en Capas** sobre Laravel 12. Esta decisión maximiza la velocidad de entrega dentro del horizonte académico de 22 semanas, mantiene la simplicidad operativa para un equipo pequeño y preserva fronteras claras entre módulos de dominio para evolucionar incrementalmente sin reescrituras.

### Capas del Sistema

1. **Capa de Cliente (Navegador Web):** Renderizado HTML semántico con estilos Tailwind CSS, interactividad ligera en Alpine.js (vista previa de extracción IA, filtros dinámicos, alertas de conflicto), iconografía Lucide Icons y gráficos analíticos con Chart.js.
2. **Capa de Presentación (Laravel Blade + Vite):** Plantillas Blade reutilizables (`x-components`), compaginación de activos con Vite y soporte de localización bilingüe (`es` / `en`).
3. **Capa de Aplicación (HTTP / Controladores / Form Requests / Policies):** Recibe peticiones HTTP, aplica middleware de autenticación, autorización RBAC (`Policies` y `Gates`), limitación de tasa (*rate limiting*) y validación estricta de entrada mediante `FormRequest`. Los controladores son delgados y delegan toda regla de negocio a la capa de servicios.
4. **Capa de Dominio y Servicios (Services + DTOs + Contracts):** Encapsula la lógica de negocio (ciclo de vida de propiedades On Market, gestión de comparables, cálculo de métricas derivadas como margen ARV/oferta, orquestación de extracción IA y registro de auditoría). Define contratos PHP (`Interfaces`) para dependencias externas.
5. **Capa de Persistencia e Integraciones Externas:** Modelos Eloquent sobre MySQL 8.4 (con transacciones y bloqueo optimista) y adaptadores HTTP concretos (Laravel HTTP Client) hacia proveedores de IA externos o hacia el proveedor simulado de desarrollo.

### Módulos Funcionales

- **Módulo de Autenticación y Usuarios (`Auth & Users`):** Inicio de sesión, gestión de roles (`admin`, `analyst`) y control de acceso.
- **Módulo de Propiedades On Market (`Properties`):** Registro estructurado, búsqueda avanzada, filtros por estado/rango financiero, edición con control de concurrencia y transiciones de estado.
- **Módulo de Comparables (`Comparables`):** Asociación 1:N de propiedades comparables por cada propiedad On Market, con validación de coherencia y cálculo de promedios de referencia.
- **Módulo de Extracción IA (`AI Extraction`):** Procesamiento de lenguaje natural sobre descripciones textuales, validación de esquema, trazabilidad de invocaciones y confirmación humana.
- **Módulo de Analítica y Reportes (`Dashboard & Reporting`):** Indicadores operativos (propiedades por estado, tasa de avance a oferta, métricas de precisión de extracción IA y exportación CSV).
- **Módulo de Auditoría (`Audit`):** Bitácora inmutable de creación, modificación, cambios de estado y extracciones de IA.
- **Módulo de Evaluación Académica (`Academic Evaluation`):** Registro y comparación controlada entre el método manual y el asistido por IA (tiempos, precisión de campos y reducción de errores).

---

## 4. Stack Tecnológico

| Capa | Tecnología | Versión | Justificación |
| :--- | :--- | :--- | :--- |
| **Backend** | PHP + Laravel | PHP 8.3+ / 8.4, Laravel 12 | Ecosistema maduro con MVC, Eloquent ORM, Form Requests, Policies, HTTP Client, localización y testing integrados. |
| **Frontend** | Blade + Tailwind CSS + Alpine.js + Vite | Tailwind 3/4, Alpine 3, Vite 6 | Interfaz moderna y reactiva sin la complejidad operativa de mantener una SPA desacoplada y una API duplicada. |
| **Visualización e Iconos** | Chart.js + Lucide Icons | Última estable | Gráficos livianos para KPIs inmobiliarios e iconografía consistente. |
| **Base de Datos** | MySQL | 8.4 LTS | Integridad referencial estricta, soporte transaccional InnoDB, precisión `DECIMAL` y amplia disponibilidad en hosting/VPS. |
| **Integración IA** | Laravel HTTP Client + OpenAI / Gemini API | APIs REST HTTPS | Consumo directo sin SDKs propietarios acoplados, con control de timeouts, reintentos y validación de respuesta. |
| **Calidad y Estilo** | PHPUnit / Pest + Laravel Pint | Estables para Laravel 12 | Pruebas unitarias, de integración y formato PSR-12 automatizado. |

---

## 5. Estructura de Carpetas en Laravel 12

La estructura organiza la aplicación respetando las convenciones de Laravel 12 e incorporando carpetas explícitas para contratos, DTOs, servicios de dominio y adaptadores de IA:

```text
app/
├── Contracts/
│   └── AI/
│       └── PropertyDescriptionExtractorInterface.php
├── DTOs/
│   ├── AI/
│   │   └── ExtractedPropertyData.php
│   └── Property/
│       ├── PropertyFilterDTO.php
│       └── PropertyUpsertDTO.php
├── Enums/
│   ├── AreaUnit.php
│   ├── ExtractionStatus.php
│   ├── PropertyCondition.php
│   └── UserRole.php
├── Exceptions/
│   ├── AiExtractionException.php
│   └── ConcurrencyConflictException.php
├── Http/
│   ├── Controllers/
│   │   ├── AuditLogController.php
│   │   ├── ComparableController.php
│   │   ├── DashboardController.php
│   │   ├── EvaluationController.php
│   │   ├── LocaleController.php
│   │   ├── PropertyAiExtractionController.php
│   │   ├── PropertyController.php
│   │   ├── ReportController.php
│   │   └── UserController.php
│   ├── Middleware/
│   │   └── SetLocaleMiddleware.php
│   └── Requests/
│       ├── AI/ExtractPropertyDescriptionRequest.php
│       ├── Comparable/StoreComparableRequest.php
│       ├── Comparable/UpdateComparableRequest.php
│       ├── Property/StorePropertyRequest.php
│       └── Property/UpdatePropertyRequest.php
├── Models/
│   ├── AiExtraction.php
│   ├── AuditLog.php
│   ├── Comparable.php
│   ├── EvaluationResult.php
│   ├── EvaluationSession.php
│   ├── NegotiationStatus.php
│   ├── Property.php
│   ├── PropertyStatusHistory.php
│   ├── Role.php
│   └── User.php
├── Policies/
│   ├── AuditLogPolicy.php
│   ├── ComparablePolicy.php
│   ├── PropertyPolicy.php
│   └── UserPolicy.php
├── Providers/
│   ├── AiServiceProvider.php
│   └── AppServiceProvider.php
└── Services/
    ├── AI/
    │   ├── GeminiPropertyExtractor.php
    │   ├── OpenAiPropertyExtractor.php
    │   ├── PropertyExtractionOrchestrator.php
    │   ├── SchemaValidator.php
    │   └── SimulatedPropertyExtractor.php
    ├── Audit/
    │   └── AuditLoggerService.php
    ├── Evaluation/
    │   └── AcademicEvaluationService.php
    ├── Property/
    │   ├── ComparableService.php
    │   ├── PropertyMetricsService.php
    │   └── PropertyService.php
    └── Reports/
        └── ReportExportService.php
```

---

## 6. Aplicación de Principios SOLID

1. **S — Principio de Responsabilidad Única (SRP):**
   - `StorePropertyRequest` y `UpdatePropertyRequest` únicamente validan tipos, rangos y obligatoriedad.
   - `PropertyController` únicamente coordina el ciclo HTTP (autoriza, invoca al servicio y retorna vista o redirección).
   - `PropertyService` gestiona el ciclo de vida de la propiedad, la transacción y la verificación de versión optimista.
   - `AuditLoggerService` tiene como única responsabilidad registrar eventos inmutables de auditoría.
   - `SchemaValidator` valida y normaliza el JSON retornado por cualquier proveedor de IA antes de entregarlo al usuario.
2. **O — Principio Abierto/Cerrado (OCP):**
   - Nuevos proveedores de IA se integran implementando `PropertyDescriptionExtractorInterface` y registrándolos en `AiServiceProvider`, sin modificar controladores ni el orquestador.
3. **L — Principio de Sustitución de Liskov (LSP):**
   - `OpenAiPropertyExtractor`, `GeminiPropertyExtractor` y `SimulatedPropertyExtractor` cumplen el mismo contrato de entrada/salida y excepciones tipadas (`AiExtractionException`).
4. **I — Principio de Segregación de Interfaces (ISP):**
   - `PropertyDescriptionExtractorInterface` expone solo los métodos necesarios para extracción de descripciones (`extract`, `providerName`, `isSimulated`).
5. **D — Principio de Inversión de Dependencias (DIP):**
   - El orquestador y controladores dependen de la abstracción `PropertyDescriptionExtractorInterface`, resuelta por el contenedor de Laravel según `config/ai.php`.

---

## 7. Arquitectura del Módulo de Inteligencia Artificial

### 7.1 Contrato e Interfaz de Extracción

```php
<?php

namespace App\Contracts\AI;

use App\DTOs\AI\ExtractedPropertyData;

interface PropertyDescriptionExtractorInterface
{
    public function extract(string $description): ExtractedPropertyData;

    public function providerName(): string;

    public function isSimulated(): bool;
}
```

### 7.2 Esquema Canónico de Salida (`ExtractedPropertyData`)

| Campo | Tipo | Rango / Valores Permitidos | Obligatorio |
| :--- | :--- | :--- | :--- |
| `area_value` | `float \| null` | `10.0` a `50000.0` | No (`null` si no figura en el texto) |
| `area_unit` | `string \| null` | `sqft`, `sqm`, o `null` | No |
| `area_sqm` | `float \| null` | Calculado (`sqft * 0.092903` si `area_unit=sqft`) | No |
| `bedrooms` | `int \| null` | `0` a `20` | No (`null` si ausente) |
| `bathrooms` | `float \| null` | `0.0` a `20.0` (admite medios baños, ej. `2.5`) | No (`null` si ausente) |
| `garage` | `string \| null` | Descripción breve del garaje (ej. `2-car detached`) | No (`null` si ausente) |
| `property_condition` | `string \| null` | `excellent`, `good`, `fair`, `needs_rehab`, `as_is` o `null` | No (`null` si ausente) |
| `is_simulated` | `bool` | `true` solo cuando se usa `SimulatedPropertyExtractor` | Sí |

### 7.3 Comparación Documentada de Proveedores de IA

| Criterio | OpenAI GPT-4o-mini | Google Gemini 2.5 Flash | Anthropic Claude 3.5 Haiku | `SimulatedPropertyExtractor` (Dev/Test) |
| :--- | :--- | :--- | :--- | :--- |
| **Rol en el proyecto** | Proveedor principal recomendado en producción. | Proveedor alternativo principal en producción (bajo costo / cuota gratuita para pilotos). | Alternativa evaluada de alta precisión semántica. | Proveedor determinista para desarrollo local, CI/CD y demostraciones sin API Key. |
| **Soporte de salida JSON estricta** | Nativo (`response_format: json_schema` / `json_object`). | Nativo (`responseMimeType: application/json` + `responseSchema`). | Mediante *tool use* o instrucciones estrictas con validación en servidor. | Garantizado (construye `ExtractedPropertyData` por reglas/regex). |
| **Latencia estimada** | 1,2 – 2,5 s | 1,0 – 2,2 s | 1,5 – 3,0 s | < 20 ms |
| **Costo relativo estimado** | Muy bajo (~USD $0,15 / 1M tokens entrada, ~$0,60 / 1M salida). | Muy bajo (nivel gratuito disponible en AI Studio y tarifa baja en pago por uso). | Bajo-medio (~USD $0,80 / 1M entrada, ~$4,00 / 1M salida). | $0 (sin consumo de red ni API externa). |
| **Manejo bilingüe (EN/ES)** | Sobresaliente en anuncios de EE. UU. (Minneapolis) y notas en español. | Sobresaliente en extracción estructurada bilingüe. | Sobresaliente en matices de condición del inmueble. | Limitado a patrones léxicos conocidos (no reemplaza un LLM real). |
| **Riesgos principales** | Dependencia de facturación en USD y límites de cuota. | Cambios de versión en modelos preview; requiere fijar versión estable. | Costo ligeramente superior para volumen alto de pruebas. | Sin comprensión semántica profunda; debe etiquetarse visiblemente en UI. |

**Recomendación técnica:** Configurar **OpenAI GPT-4o-mini** o **Google Gemini 2.5 Flash** mediante `AI_PROVIDER=openai|gemini`, manteniendo **`SimulatedPropertyExtractor`** como respaldo explícitamente etiquetado (`Modo Simulado — Solo Desarrollo/Pruebas`) únicamente en desarrollo/pruebas cuando no exista API Key. En producción, la ausencia de API Key deshabilita la extracción IA mostrando aviso informativo, manteniendo 100 % operativo el registro manual.

### 7.4 Salvaguardas Operativas del Módulo IA

- **Confirmación humana obligatoria:** La extracción IA únicamente prellena una vista previa editable; el analista revisa, corrige si es necesario y confirma qué campos aplicar sin sobrescribir datos existentes sin autorización.
- **Límites y tolerancia a fallos:** Timeout HTTP de 12 segundos, rate limiting por usuario, registro de errores en `ai_extractions` y degradación limpia al registro manual.
- **Prevención de Prompt Injection:** La descripción inmobiliaria se trata siempre como dato no confiable encapsulado en el mensaje de usuario, nunca como instrucción del sistema.
- **Trazabilidad:** Cada invocación persiste `extracted_payload` (salida IA) separado de `confirmed_payload` (datos aprobados por el analista).

---

## 8. Arquitectura de Seguridad y Protección de Datos

| Dimensión | Controles Implementados |
| :--- | :--- |
| **Autenticación** | Sesiones HTTP seguras de Laravel (`HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS), contraseñas cifradas con `bcrypt`, regeneración de sesión al autenticar. |
| **Autorización (RBAC)** | Roles `admin` y `analyst` aplicados mediante `Policies` y `Gates` en todos los recursos. |
| **Validación y Sanitización** | `FormRequest` en todas las entradas, escape automático Blade (`{{ }}`) contra XSS y consultas parametrizadas Eloquent contra SQL Injection. |
| **Protección CSRF y Rate Limiting** | Token CSRF obligatorio y throttle específico en endpoints de login y extracción IA. |
| **Gestión de Secretos** | Credenciales y API Keys exclusivamente en `.env`, excluidas del control de versiones (`.gitignore`). |
| **Protección de Datos (Ley 1581 de 2012)** | Minimización de datos personales, datos sintéticos/públicos en desarrollo y auditoría inmutable de cambios. |

---

## 9. Control de Concurrencia y Transaccionalidad

1. **Bloqueo Optimista (`Optimistic Locking`):**
   - La tabla `properties` incluye la columna `version` (inicia en `1`).
   - Cada formulario de edición envía `version` oculto.
   - Al actualizar, `PropertyService` ejecuta `UPDATE properties SET ..., version = version + 1 WHERE id = ? AND version = ?`.
   - Si 0 filas son afectadas, se lanza `ConcurrencyConflictException`, notificando al analista que otro usuario modificó la propiedad concurrentemente, evitando sobrescrituras silenciosas.
2. **Transacciones ACID:**
   - Operaciones compuestas (propiedad + historial de estado + auditoría) se ejecutan en `DB::transaction()`.

---

## 10. Estrategia de Despliegue, Respaldos y Recuperación

- **Entorno de Producción:** Servidor Linux con Nginx (HTTPS/TLS 1.3), PHP-FPM 8.3/8.4, Laravel 12 con assets compilados por Vite y MySQL 8.4.
- **Respaldos:** `mysqldump --single-transaction` diario cifrado con retención de 30 días y verificación periódica de restauración.
- **Monitoreo:** Logs rotados diariamente, monitoreo de errores HTTP y latencia de proveedor IA.

---

## 11. Referencias a Diagramas y ADRs

- Decisiones arquitectónicas detalladas: [`DECISIONES_TECNICAS.md`](./DECISIONES_TECNICAS.md)
- Plan técnico y cronograma de 22 semanas: [`PLAN_DESARROLLO.md`](./PLAN_DESARROLLO.md)
- Diagramas Mermaid: carpeta [`diagrams/`](./diagrams/)
