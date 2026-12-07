# Diccionario de Datos — Sistema Web con IA para Análisis de Propiedades Inmobiliarias (Minneapolis 2026)

**Proyecto:** Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026  
**Organización caso de aplicación:** Ardila Property (Minneapolis, MN, EE. UU.)  
**Referencia académica:** Propuesta UTS Código `65-2026-273` (`F-DC-124`)  
**Motor:** MySQL 8.4 LTS (`InnoDB`, `utf8mb4`, `utf8mb4_unicode_ci`)  
**Versión:** 1.0  

---

## Convenciones de Origen de Campos

- **`F-DC-124`**: Campo derivado directamente de los requisitos, problemática, objetivos específicos, resultados esperados o consideraciones éticas de `F-DC-124`.
- **`Complementario`**: Campo técnico añadido para integridad relacional, concurrencia optimista, auditoría, interoperabilidad con anuncios estadounidenses (`sqft`, `zip_code`, `listing_url`), trazabilidad de IA o portabilidad.

---

## 1. Tabla: `roles`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador único del rol. |
| `name` | `VARCHAR(80)` | NO | — | — | F-DC-124 | Nombre visible del rol (`Administrador`, `Analista Inmobiliario`). |
| `slug` | `VARCHAR(80)` | NO | — | `UNIQUE` | Complementario | Identificador estable (`admin`, `analyst`). |
| `description` | `TEXT` | SÍ | `NULL` | — | Complementario | Descripción del alcance funcional del rol. |
| `permissions_json` | `JSON` | SÍ | `NULL` | — | Complementario | Permisos granulares asignados al rol. |
| `created_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de creación. |
| `updated_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de última modificación. |

---

## 2. Tabla: `users`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador único del usuario. |
| `role_id` | `BIGINT UNSIGNED` | NO | — | `FK -> roles.id` (`RESTRICT`) | F-DC-124 | Rol asignado para control de acceso. |
| `name` | `VARCHAR(120)` | NO | — | — | F-DC-124 | Nombre completo del usuario. |
| `email` | `VARCHAR(191)` | NO | — | `UNIQUE` | F-DC-124 | Correo corporativo de acceso. |
| `password` | `VARCHAR(255)` | NO | — | — | F-DC-124 | Hash criptográfico de contraseña (`bcrypt`). |
| `is_active` | `TINYINT(1)` | NO | `1` | — | Complementario | Estado de activación de cuenta. |
| `locale` | `VARCHAR(10)` | NO | `'es'` | — | Complementario | Idioma preferido (`es`, `en`). |
| `email_verified_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Verificación de correo. |
| `remember_token` | `VARCHAR(100)` | SÍ | `NULL` | — | Complementario | Token de sesión persistente. |
| `created_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de creación. |
| `updated_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de actualización. |

---

## 3. Tabla: `negotiation_statuses`

Catálogo configurable de 7 estados propuestos (`Registrada`, `En análisis`, `En contacto`, `Oferta realizada`, `En negociación`, `Descartada`, `Cerrada`) — *propuesta técnica pendiente de validación con Ardila Property*.

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador único del estado. |
| `name` | `VARCHAR(80)` | NO | — | — | F-DC-124 | Etiqueta visible del estado. |
| `slug` | `VARCHAR(80)` | NO | — | `UNIQUE` | Complementario | Código técnico único. |
| `color` | `VARCHAR(20)` | NO | `'#64748B'` | — | Complementario | Color hexadecimal para badges UI. |
| `sort_order` | `TINYINT UNSIGNED` | NO | `0` | — | Complementario | Orden secuencial del flujo. |
| `is_terminal` | `TINYINT(1)` | NO | `0` | — | Complementario | Indica estado terminal (`Descartada`, `Cerrada`). |
| `description` | `TEXT` | SÍ | `NULL` | — | Complementario | Definición operativa del estado. |
| `created_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de creación. |
| `updated_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de modificación. |

---

## 4. Tabla: `properties`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador único de la propiedad. |
| `address` | `VARCHAR(255)` | NO | — | `INDEX` | F-DC-124 | Dirección física del inmueble. |
| `city` | `VARCHAR(100)` | NO | `'Minneapolis'` | — | F-DC-124 | Ciudad (`Minneapolis` por defecto). |
| `state` | `VARCHAR(50)` | NO | `'MN'` | — | Complementario | Estado geográfico (`MN` por defecto). |
| `zip_code` | `VARCHAR(20)` | SÍ | `NULL` | — | Complementario | Código postal. |
| `listing_price` | `DECIMAL(12,2)` | NO | — | `>= 0` | F-DC-124 | Precio publicado en USD. |
| `offer_price` | `DECIMAL(12,2)` | SÍ | `NULL` | `>= 0` | F-DC-124 | Precio de oferta en USD. |
| `arv` | `DECIMAL(12,2)` | SÍ | `NULL` | `>= 0` | F-DC-124 | After Repair Value (ARV) en USD. |
| `annual_taxes` | `DECIMAL(12,2)` | SÍ | `NULL` | `>= 0` | F-DC-124 | Impuestos prediales anuales (*taxes*) en USD. |
| `debt_amount` | `DECIMAL(12,2)` | SÍ | `NULL` | `>= 0` | F-DC-124 | Deuda o gravamen asociado en USD. |
| `area_value` | `DECIMAL(10,2)` | SÍ | `NULL` | `> 0` | Complementario | Área en su unidad original. |
| `area_unit` | `ENUM('sqft','sqm')` | NO | `'sqft'` | — | Complementario | Unidad de medida original (`sqft` o `sqm`). |
| `area_sqm` | `DECIMAL(10,2)` | SÍ | `NULL` | `> 0` | F-DC-124 | Área normalizada en metros cuadrados (`m²`). |
| `bedrooms` | `TINYINT UNSIGNED` | SÍ | `NULL` | — | F-DC-124 | Número de dormitorios. |
| `bathrooms` | `DECIMAL(4,1)` | SÍ | `NULL` | `>= 0` | F-DC-124 | Número de baños (soporta medios baños ej. `2.5`). |
| `garage` | `VARCHAR(120)` | SÍ | `NULL` | — | F-DC-124 | Información del garaje. |
| `property_condition` | `VARCHAR(120)` | SÍ | `NULL` | — | F-DC-124 | Condición física de la vivienda. |
| `original_description` | `LONGTEXT` | SÍ | `NULL` | — | F-DC-124 | Descripción original del anuncio (insumo IA). |
| `listing_url` | `VARCHAR(500)` | SÍ | `NULL` | — | Complementario | Enlace público de la publicación. |
| `negotiation_status_id` | `BIGINT UNSIGNED` | NO | — | `FK -> negotiation_statuses.id` | F-DC-124 | Estado actual de negociación. |
| `analyst_notes` | `TEXT` | SÍ | `NULL` | — | Complementario | Observaciones del analista. |
| `assigned_user_id` | `BIGINT UNSIGNED` | SÍ | `NULL` | `FK -> users.id` | Complementario | Analista responsable. |
| `created_by` | `BIGINT UNSIGNED` | NO | — | `FK -> users.id` | Complementario | Usuario creador. |
| `updated_by` | `BIGINT UNSIGNED` | SÍ | `NULL` | `FK -> users.id` | Complementario | Último editor. |
| `version` | `INT UNSIGNED` | NO | `1` | `>= 1` | Complementario | Control de concurrencia optimista. |
| `deleted_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Archivado lógico (*soft delete*). |
| `created_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de registro. |
| `updated_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de actualización. |

---

## 5. Tabla: `comparables`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador único del comparable. |
| `property_id` | `BIGINT UNSIGNED` | NO | — | `FK -> properties.id` (`CASCADE`) | F-DC-124 | Propiedad On Market asociada. |
| `address` | `VARCHAR(255)` | NO | — | — | F-DC-124 | Dirección del comparable. |
| `city` | `VARCHAR(100)` | NO | `'Minneapolis'` | — | Complementario | Ciudad del comparable. |
| `state` | `VARCHAR(50)` | NO | `'MN'` | — | Complementario | Estado del comparable. |
| `zip_code` | `VARCHAR(20)` | SÍ | `NULL` | — | Complementario | Código postal. |
| `sale_price` | `DECIMAL(12,2)` | NO | — | `>= 0` | F-DC-124 | Precio de venta/referencia en USD. |
| `area_value` | `DECIMAL(10,2)` | SÍ | `NULL` | `> 0` | Complementario | Área original. |
| `area_unit` | `ENUM('sqft','sqm')` | NO | `'sqft'` | — | Complementario | Unidad de área. |
| `area_sqm` | `DECIMAL(10,2)` | SÍ | `NULL` | `> 0` | F-DC-124 | Área normalizada en `m²`. |
| `bedrooms` | `TINYINT UNSIGNED` | SÍ | `NULL` | — | F-DC-124 | Dormitorios. |
| `bathrooms` | `DECIMAL(4,1)` | SÍ | `NULL` | `>= 0` | F-DC-124 | Baños. |
| `garage` | `VARCHAR(120)` | SÍ | `NULL` | — | F-DC-124 | Garaje. |
| `property_condition` | `VARCHAR(120)` | SÍ | `NULL` | — | F-DC-124 | Condición física. |
| `distance_miles` | `DECIMAL(5,2)` | SÍ | `NULL` | `>= 0` | Complementario | Distancia en millas respecto a la propiedad principal. |
| `sale_date` | `DATE` | SÍ | `NULL` | — | Complementario | Fecha de cierre/venta. |
| `source_url` | `VARCHAR(500)` | SÍ | `NULL` | — | Complementario | Enlace a la fuente original. |
| `notes` | `TEXT` | SÍ | `NULL` | — | Complementario | Observaciones comparativas. |
| `created_by` | `BIGINT UNSIGNED` | NO | — | `FK -> users.id` | Complementario | Usuario creador. |
| `updated_by` | `BIGINT UNSIGNED` | SÍ | `NULL` | `FK -> users.id` | Complementario | Último editor. |
| `deleted_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Desvinculación lógica (*soft delete*). |
| `created_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de creación. |
| `updated_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de modificación. |

---

## 6. Tabla: `property_status_histories`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador único del evento. |
| `property_id` | `BIGINT UNSIGNED` | NO | — | `FK -> properties.id` | F-DC-124 | Propiedad afectada. |
| `previous_status_id` | `BIGINT UNSIGNED` | SÍ | `NULL` | `FK -> negotiation_statuses.id` | Complementario | Estado anterior (`NULL` en creación inicial). |
| `new_status_id` | `BIGINT UNSIGNED` | NO | — | `FK -> negotiation_statuses.id` | F-DC-124 | Nuevo estado asignado. |
| `changed_by` | `BIGINT UNSIGNED` | NO | — | `FK -> users.id` | Complementario | Usuario que efectuó el cambio. |
| `notes` | `TEXT` | SÍ | `NULL` | — | Complementario | Observación del cambio de estado. |
| `changed_at` | `TIMESTAMP` | NO | `CURRENT_TIMESTAMP` | — | Complementario | Marca temporal del cambio. |

---

## 7. Tabla: `ai_extractions`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador único de la extracción. |
| `property_id` | `BIGINT UNSIGNED` | SÍ | `NULL` | `FK -> properties.id` (`SET NULL`) | F-DC-124 | Propiedad asociada (opcional hasta confirmación). |
| `user_id` | `BIGINT UNSIGNED` | NO | — | `FK -> users.id` | Complementario | Analista solicitante. |
| `provider` | `VARCHAR(60)` | NO | — | — | F-DC-124 | Proveedor (`openai`, `gemini`, `simulated`). |
| `model` | `VARCHAR(100)` | NO | — | — | Complementario | Modelo específico utilizado. |
| `is_simulated` | `TINYINT(1)` | NO | `0` | — | Complementario | Bandera explícita de modo simulado en dev/test. |
| `source_description` | `LONGTEXT` | NO | — | — | F-DC-124 | Descripción original analizada. |
| `extracted_payload` | `JSON` | SÍ | `NULL` | — | F-DC-124 | Datos crudos extraídos por IA. |
| `confirmed_payload` | `JSON` | SÍ | `NULL` | — | Complementario | Datos revisados y confirmados por el analista. |
| `status` | `ENUM('pending_review','confirmed','discarded','failed')` | NO | `'pending_review'` | — | Complementario | Estado del flujo *human-in-the-loop*. |
| `error_message` | `TEXT` | SÍ | `NULL` | — | Complementario | Mensaje técnico de fallo si `status='failed'`. |
| `latency_ms` | `INT UNSIGNED` | SÍ | `NULL` | — | Complementario | Latencia de respuesta en milisegundos. |
| `confirmed_by` | `BIGINT UNSIGNED` | SÍ | `NULL` | `FK -> users.id` | Complementario | Usuario que confirmó la extracción. |
| `confirmed_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de confirmación. |
| `created_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de solicitud. |
| `updated_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de actualización. |

---

## 8. Tabla: `audit_logs`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador único del evento. |
| `user_id` | `BIGINT UNSIGNED` | SÍ | `NULL` | `FK -> users.id` (`SET NULL`) | F-DC-124 | Usuario responsable. |
| `action` | `VARCHAR(80)` | NO | — | — | Complementario | Acción (`property.created`, `property.updated`, `status.changed`, `ai.confirmed`, etc.). |
| `auditable_type` | `VARCHAR(120)` | NO | — | — | Complementario | Modelo/entidad afectada. |
| `auditable_id` | `BIGINT UNSIGNED` | SÍ | `NULL` | — | Complementario | ID del registro afectado. |
| `old_values` | `JSON` | SÍ | `NULL` | — | Complementario | Valores previos. |
| `new_values` | `JSON` | SÍ | `NULL` | — | Complementario | Valores nuevos. |
| `ip_address` | `VARCHAR(45)` | SÍ | `NULL` | — | Complementario | IP de origen. |
| `user_agent` | `VARCHAR(255)` | SÍ | `NULL` | — | Complementario | Agente de usuario. |
| `created_at` | `TIMESTAMP` | NO | `CURRENT_TIMESTAMP` | — | Complementario | Marca temporal inmutable. |

---

## 9. Tabla: `evaluation_sessions`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador de sesión. |
| `title` | `VARCHAR(150)` | NO | — | — | F-DC-124 | Título de la evaluación comparativa. |
| `description` | `TEXT` | SÍ | `NULL` | — | Complementario | Protocolo y alcance de la sesión. |
| `evaluator_id` | `BIGINT UNSIGNED` | NO | — | `FK -> users.id` | F-DC-124 | Responsable de la evaluación. |
| `status` | `ENUM('draft','in_progress','completed')` | NO | `'draft'` | — | Complementario | Estado de la sesión. |
| `started_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Inicio de la evaluación. |
| `completed_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Cierre de la evaluación. |
| `created_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de creación. |
| `updated_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de actualización. |

---

## 10. Tabla: `evaluation_results`

| Columna | Tipo MySQL 8.4 | Nulo | Default | Restricciones / Llaves | Origen | Descripción |
|---|---|:---:|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NO | `AUTO_INCREMENT` | `PK` | Complementario | Identificador del resultado. |
| `evaluation_session_id` | `BIGINT UNSIGNED` | NO | — | `FK -> evaluation_sessions.id` | F-DC-124 | Sesión asociada. |
| `property_id` | `BIGINT UNSIGNED` | SÍ | `NULL` | `FK -> properties.id` (`SET NULL`) | Complementario | Propiedad vinculada opcionalmente. |
| `reference_case_code` | `VARCHAR(40)` | NO | — | `UNIQUE(session, code, method)` | Complementario | Código del caso de referencia (*ground truth*). |
| `method` | `ENUM('manual','ai_assisted')` | NO | — | Parte del `UNIQUE` | F-DC-124 | Método evaluado (`manual` vs `ai_assisted`). |
| `duration_seconds` | `INT UNSIGNED` | NO | — | — | F-DC-124 | Tiempo total empleado en segundos. |
| `fields_evaluated` | `TINYINT UNSIGNED` | NO | `6` | `> 0` | F-DC-124 | Campos evaluados (por defecto 6). |
| `fields_correct` | `TINYINT UNSIGNED` | NO | — | Suma = `fields_evaluated` | F-DC-124 | Campos correctos frente a referencia. |
| `fields_incorrect` | `TINYINT UNSIGNED` | NO | — | Suma = `fields_evaluated` | F-DC-124 | Campos incorrectos. |
| `fields_omitted` | `TINYINT UNSIGNED` | NO | — | Suma = `fields_evaluated` | F-DC-124 | Campos omitidos. |
| `analyst_corrections` | `TINYINT UNSIGNED` | NO | `0` | — | Complementario | Correcciones realizadas por el analista. |
| `total_errors` | `TINYINT UNSIGNED` | NO | — | `>= incorrect + omitted` | F-DC-124 | Total de errores del método. |
| `reference_data` | `JSON` | NO | — | — | Complementario | Respuesta de referencia verificada manualmente. |
| `recorded_data` | `JSON` | NO | — | — | Complementario | Datos registrados en la prueba. |
| `notes` | `TEXT` | SÍ | `NULL` | — | Complementario | Observaciones del caso. |
| `created_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de registro. |
| `updated_at` | `TIMESTAMP` | SÍ | `NULL` | — | Complementario | Fecha de modificación. |
