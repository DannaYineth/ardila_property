# Modelo de Datos Relacional — Sistema Web con IA para Análisis de Propiedades Inmobiliarias (Minneapolis 2026)

**Proyecto:** Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026  
**Organización caso de aplicación:** Ardila Property (Minneapolis, MN, EE. UU.)  
**Referencia académica:** Propuesta UTS Código `65-2026-273` (Modalidad Desarrollo Tecnológico)  
**Motor de base de datos:** MySQL 8.4 LTS (Motor `InnoDB`, Charset `utf8mb4`, Collation `utf8mb4_unicode_ci`)  
**Versión del documento:** 1.0  

---

## Tabla de Contenido

1. [Propósito y Alcance del Modelo](#1-propósito-y-alcance-del-modelo)
2. [Decisiones de Arquitectura de Datos](#2-decisiones-de-arquitectura-de-datos)
3. [Análisis de Diseño: `comparables` Independiente vs. Autorrelación](#3-análisis-de-diseño-comparables-independiente-vs-autorrelación)
4. [Catálogo de Estados de Negociación (Propuesta Técnica)](#4-catálogo-de-estados-de-negociación-propuesta-técnica)
5. [Integridad Referencial e Invariantes de Dominio](#5-integridad-referencial-e-invariantes-de-dominio)
6. [Estrategia de Índices y Patrones de Consulta](#6-estrategia-de-índices-y-patrones-de-consulta)
7. [Control de Concurrencia Optimista y Transacciones](#7-control-de-concurrencia-optimista-y-transacciones)
8. [Estrategia de Migraciones, Retención, Respaldo y Recuperación](#8-estrategia-de-migraciones-retención-respaldo-y-recuperación)
9. [Riesgos, Supuestos y Validaciones Pendientes](#9-riesgos-supuestos-y-validaciones-pendientes)

---

## 1. Propósito y Alcance del Modelo

El modelo relacional resuelve las falencias identificadas en la propuesta `F-DC-124` (código `65-2026-273`) respecto al flujo actual en hojas de cálculo compartidas de Ardila Property: pérdida o sobrescritura simultánea de registros, ausencia de estructura uniforme para propiedades *On Market* y sus comparables, transcripción manual propensa a errores desde descripciones textuales y falta de trazabilidad sobre cambios de estado.

El esquema se organiza en **cuatro dominios funcionales** (10 tablas):

| Dominio | Tablas | Propósito principal |
|---|---|---|
| **Identidad y Acceso** | `roles`, `users` | Control de acceso basado en roles (RBAC), responsabilidad por usuario y cumplimiento de principios de confidencialidad (Ley 1581 de 2012). |
| **Núcleo Inmobiliario** | `negotiation_statuses`, `properties`, `comparables`, `property_status_histories` | Registro centralizado de propiedades *On Market*, comparables de mercado, ciclo de negociación e historial cronológico de transiciones. |
| **Asistencia con IA y Auditoría** | `ai_extractions`, `audit_logs` | Trazabilidad de extracciones de PLN (reales o simuladas), confirmación humana obligatoria (*human-in-the-loop*) y bitácora de auditoría de cambios. |
| **Evaluación Comparativa** | `evaluation_sessions`, `evaluation_results` | Medición empírica antes/después (método manual vs. asistido por IA) en tiempo de registro, precisión de campos y reducción de errores. |

> [!NOTE]
> El alcance de la IA es estrictamente de **extracción y estructuración textual** (área, dormitorios, baños, garaje y condición de la vivienda). El modelo separa explícitamente los datos sugeridos por la IA (`ai_extractions.extracted_payload`) de los datos confirmados por el analista (`ai_extractions.confirmed_payload` y `properties`), garantizando que la IA nunca sobrescribe registros sin validación humana ni emite valoraciones automáticas.

---

## 2. Decisiones de Arquitectura de Datos

| Decisión | Elección | Justificación técnica |
|---|---|---|
| **Motor y codificación** | MySQL 8.4, `InnoDB`, `utf8mb4_unicode_ci` | Soporte ACID completo, claves foráneas estrictas, restricciones `CHECK` nativas (desde MySQL 8.0.16), tipo `JSON` nativo y soporte completo Unicode (acentos en español y caracteres especiales de anuncios). |
| **Claves primarias** | `BIGINT UNSIGNED AUTO_INCREMENT` | Óptimo para índices agrupados (*clustered index*) en `InnoDB`, evita fragmentación de páginas de UUIDv4 y reduce tamaño de índices secundarios. |
| **Precisión monetaria** | `DECIMAL(12,2)` (USD) | Exactitud decimal sin errores de punto flotante; soporta precios hasta `9,999,999,999.99`. |
| **Unidades de área** | `area_value` + `area_unit` (`sqft`/`sqm`) + `area_sqm` | Los anuncios de Minneapolis se publican en pies cuadrados (`sqft`), mientras que la propuesta académica solicita reporte en metros cuadrados (`m²`). Almacenar el valor original y el valor normalizado (`area_sqm = sqft * 0.092903`) evita pérdida de precisión y permite filtros uniformes y adaptación futura al mercado colombiano. |
| **Borrado lógico (*Soft Deletes*)** | `deleted_at` en `properties` y `comparables` | Previene pérdida accidental de datos operativos e históricos sin romper auditoría ni evaluaciones pasadas. |
| **Concurrencia** | Columna `version INT UNSIGNED` en `properties` | Resuelve directamente el problema de sobrescritura simultánea en hojas compartidas detectado en `F-DC-124`. |
| **Portabilidad geográfica** | `city` (default `'Minneapolis'`), `state` (default `'MN'`), `zip_code` | Permite operar el caso de Minneapolis por defecto y replantear el sistema a ciudades de Colombia sin cambios de esquema. |

---

## 3. Análisis de Diseño: `comparables` Independiente vs. Autorrelación

Una decisión clave del modelo es representar las propiedades comparables en una tabla independiente `comparables` vinculada a `properties.id` mediante llave foránea, en lugar de implementar una autorrelación (`properties.parent_property_id` o tabla puente `property_comparables` apuntando a `properties`).

### Matriz comparativa técnica

| Criterio | Tabla independiente `comparables` (Elegida) | Autorrelación en `properties` (Descartada) |
|---|---|---|
| **Semántica de dominio** | Un comparable suele ser una propiedad **externa ya vendida/cerrada** usada como referencia de mercado, no una oportunidad *On Market* en cartera. | Mezcla oportunidades activas *On Market* con referencias históricas vendidas en la misma entidad. |
| **Ciclo de vida y estados** | Los comparables **no tienen ciclo de negociación**, ni `offer_price`, ni `arv`, ni `debt_amount`, ni `assigned_user_id`, ni historial de estados. | Obliga a dejar múltiples columnas nulas o crear estados artificiales ("Comparable") que contaminan la máquina de estados. |
| **Consultas y métricas *On Market*** | Todas las consultas de cartera activa (`COUNT`, promedios de `listing_price`, filtros por estado) operan limpiamente sobre `properties` sin filtros defensivos (`WHERE is_comparable = 0`). | Riesgo constante de contaminar KPIs, reportes y dashboards si una consulta omite el filtro discriminador. |
| **Atributos específicos** | Permite modelar atributos exclusivos del comparable: `sale_price`, `sale_date`, `distance_miles`, `source_url` sin sobrecargar `properties`. | Requiere columnas dispersas (*sparse columns*) en `properties` que no aplican a propiedades *On Market*. |
| **Integridad y simplicidad** | Restricciones `NOT NULL` y `CHECK` específicas para cada entidad; índices más compactos y selectivos. | Reglas condicionales complejas y mayor acoplamiento en validaciones de aplicación. |

### Conclusión del análisis
Modelar `comparables` como entidad independiente vinculada por `property_id -> properties.id` (cardinalidad `1:N`) refleja fielmente el dominio inmobiliario de Ardila Property, mantiene la pureza de las métricas *On Market* y evita duplicación de lógica de estados. Si en una fase posterior se requiriera reutilizar un mismo comparable para múltiples propiedades, se podría introducir una tabla de asociación `comparable_property` sin alterar el núcleo de `properties`.

---

## 4. Catálogo de Estados de Negociación (Propuesta Técnica)

> [!IMPORTANT]
> Los 7 estados definidos en `negotiation_statuses` constituyen una **propuesta técnica inicial pendiente de validación formal con los analistas de Ardila Property** durante la fase de diagnóstico (Objetivo Específico 1). Al estar modelados en una tabla catálogo (y no como `ENUM` rígido), pueden renombrarse, reordenarse o ajustarse sin migraciones destructivas.

| `sort_order` | `name` | `slug` | `color` | `is_terminal` | Propósito operativo |
|---:|---|---|---|:---:|---|
| 1 | Registrada | `registrada` | `#64748B` | `0` | Propiedad recién ingresada (manual o con asistencia IA), pendiente de revisión inicial. |
| 2 | En análisis | `en-analisis` | `#2563EB` | `0` | Analista revisando comparables, ARV, impuestos, deuda y viabilidad financiera. |
| 3 | En contacto | `en-contacto` | `#7C3AED` | `0` | Comunicación iniciada con agente/vendedor para validar condiciones del inmueble. |
| 4 | Oferta realizada | `oferta-realizada` | `#D97706` | `0` | Oferta formal registrada (`offer_price` definido) en espera de respuesta. |
| 5 | En negociación | `en-negociacion` | `#EA580C` | `0` | Contraofertas o ajuste de términos previos a cierre o descarte. |
| 6 | Descartada | `descartada` | `#DC2626` | `1` | Oportunidad rechazada por precio, condición física, deuda o falta de viabilidad. |
| 7 | Cerrada | `cerrada` | `#16A34A` | `1` | Negociación concluida exitosamente para compra/adquisición. |

---

## 5. Integridad Referencial e Invariantes de Dominio

### 5.1 Políticas de Llaves Foráneas

| Tabla hija | Columna FK | Tabla padre | `ON DELETE` | `ON UPDATE` | Justificación |
|---|---|---|---|---|---|
| `users` | `role_id` | `roles.id` | `RESTRICT` | `CASCADE` | Impide eliminar un rol mientras tenga usuarios asignados. |
| `properties` | `negotiation_status_id` | `negotiation_statuses.id` | `RESTRICT` | `CASCADE` | Protege el catálogo de estados en uso por propiedades activas o archivadas. |
| `properties` | `assigned_user_id` | `users.id` | `SET NULL` | `CASCADE` | Permite desasignar si un usuario se elimina físicamente (aunque se recomienda desactivar con `is_active = 0`). |
| `properties` | `created_by` | `users.id` | `RESTRICT` | `CASCADE` | Preserva trazabilidad de autoría del registro. |
| `properties` | `updated_by` | `users.id` | `SET NULL` | `CASCADE` | Mantiene referencia al último editor sin bloquear limpieza administrativa. |
| `comparables` | `property_id` | `properties.id` | `CASCADE` | `CASCADE` | Un comparable depende existencialmente de su propiedad; en operación normal `properties` usa *soft delete*, por lo que el `CASCADE` solo actúa ante purga física controlada. |
| `comparables` | `created_by` | `users.id` | `RESTRICT` | `CASCADE` | Preserva autoría del comparable. |
| `comparables` | `updated_by` | `users.id` | `SET NULL` | `CASCADE` | Referencia opcional al último editor. |
| `property_status_histories` | `property_id` | `properties.id` | `CASCADE` | `CASCADE` | Historial ligado al ciclo de vida físico de la propiedad. |
| `property_status_histories` | `previous_status_id` | `negotiation_statuses.id` | `RESTRICT` | `CASCADE` | Garantiza integridad histórica (es `NULL` solo en el registro inicial de creación). |
| `property_status_histories` | `new_status_id` | `negotiation_statuses.id` | `RESTRICT` | `CASCADE` | Impide dejar transiciones huérfanas. |
| `property_status_histories` | `changed_by` | `users.id` | `RESTRICT` | `CASCADE` | Garantiza trazabilidad de quién realizó el cambio de estado. |
| `ai_extractions` | `property_id` | `properties.id` | `SET NULL` | `CASCADE` | Conserva la trazabilidad de la extracción IA incluso si se purga la propiedad o si la extracción fue descartada antes de crear propiedad. |
| `ai_extractions` | `user_id` | `users.id` | `RESTRICT` | `CASCADE` | Toda extracción pertenece al analista que la invocó. |
| `ai_extractions` | `confirmed_by` | `users.id` | `SET NULL` | `CASCADE` | Registra quién confirmó los datos extraídos. |
| `audit_logs` | `user_id` | `users.id` | `SET NULL` | `CASCADE` | Permite eventos de sistema (`user_id IS NULL`) y conserva auditoría inmutable. |
| `evaluation_sessions` | `evaluator_id` | `users.id` | `RESTRICT` | `CASCADE` | Responsable de la sesión de evaluación comparativa. |
| `evaluation_results` | `evaluation_session_id` | `evaluation_sessions.id` | `CASCADE` | `CASCADE` | Los resultados pertenecen a su sesión de evaluación. |
| `evaluation_results` | `property_id` | `properties.id` | `SET NULL` | `CASCADE` | Vinculación opcional con la propiedad creada en el sistema durante la prueba. |

### 5.2 Invariantes y Restricciones `CHECK` (MySQL 8.4)

```sql
-- Invariantes en properties
ALTER TABLE properties
  ADD CONSTRAINT chk_properties_listing_price CHECK (listing_price >= 0),
  ADD CONSTRAINT chk_properties_offer_price   CHECK (offer_price IS NULL OR offer_price >= 0),
  ADD CONSTRAINT chk_properties_arv           CHECK (arv IS NULL OR arv >= 0),
  ADD CONSTRAINT chk_properties_annual_taxes  CHECK (annual_taxes IS NULL OR annual_taxes >= 0),
  ADD CONSTRAINT chk_properties_debt_amount   CHECK (debt_amount IS NULL OR debt_amount >= 0),
  ADD CONSTRAINT chk_properties_area_value    CHECK (area_value IS NULL OR area_value > 0),
  ADD CONSTRAINT chk_properties_area_sqm      CHECK (area_sqm IS NULL OR area_sqm > 0),
  ADD CONSTRAINT chk_properties_bathrooms     CHECK (bathrooms IS NULL OR bathrooms >= 0),
  ADD CONSTRAINT chk_properties_version       CHECK (version >= 1);

-- Invariantes en comparables
ALTER TABLE comparables
  ADD CONSTRAINT chk_comparables_sale_price     CHECK (sale_price >= 0),
  ADD CONSTRAINT chk_comparables_area_value     CHECK (area_value IS NULL OR area_value > 0),
  ADD CONSTRAINT chk_comparables_area_sqm       CHECK (area_sqm IS NULL OR area_sqm > 0),
  ADD CONSTRAINT chk_comparables_bathrooms      CHECK (bathrooms IS NULL OR bathrooms >= 0),
  ADD CONSTRAINT chk_comparables_distance_miles CHECK (distance_miles IS NULL OR distance_miles >= 0);

-- Invariante en property_status_histories
ALTER TABLE property_status_histories
  ADD CONSTRAINT chk_psh_distinct_status
  CHECK (previous_status_id IS NULL OR previous_status_id <> new_status_id);

-- Invariantes en evaluation_results
ALTER TABLE evaluation_results
  ADD CONSTRAINT chk_eval_fields_positive CHECK (fields_evaluated > 0),
  ADD CONSTRAINT chk_eval_fields_sum      CHECK (fields_correct + fields_incorrect + fields_omitted = fields_evaluated),
  ADD CONSTRAINT chk_eval_total_errors    CHECK (total_errors >= fields_incorrect + fields_omitted);
```

---

## 6. Estrategia de Índices y Patrones de Consulta

El volumen inicial estimado para el prototipo y la operación de Ardila Property es de **500 a 25.000 propiedades *On Market***, con un promedio de **3 a 6 comparables por propiedad** (1.500 a 150.000 filas en `comparables`) y hasta **200.000 registros de auditoría anuales**.

### 6.1 Índices Justificados por Patrón de Acceso

| Tabla | Nombre del índice | Columnas | Tipo | Patrón de consulta que optimiza |
|---|---|---|---|---|
| `roles` | `uk_roles_slug` | `(slug)` | `UNIQUE` | Resolución de rol por código en middleware RBAC. |
| `users` | `uk_users_email` | `(email)` | `UNIQUE` | Autenticación de usuarios por correo electrónico. |
| `users` | `idx_users_role_active` | `(role_id, is_active)` | `BTREE` | Listado de analistas activos asignables a propiedades. |
| `negotiation_statuses` | `uk_neg_statuses_slug` | `(slug)` | `UNIQUE` | Búsqueda de estado por identificador estable. |
| `negotiation_statuses` | `idx_neg_statuses_order` | `(sort_order, is_terminal)` | `BTREE` | Renderizado ordenado de tableros/filtros de negociación. |
| `properties` | `idx_prop_deleted_status_created` | `(deleted_at, negotiation_status_id, created_at)` | `BTREE` | **Consulta principal del listado:** propiedades activas filtradas por estado y ordenadas por fecha reciente. |
| `properties` | `idx_prop_deleted_assigned_status` | `(deleted_at, assigned_user_id, negotiation_status_id)` | `BTREE` | Vista "Mis propiedades asignadas" por analista y estado. |
| `properties` | `idx_prop_deleted_price` | `(deleted_at, listing_price)` | `BTREE` | Filtrado por rango de precio de publicación y ordenamiento financiero. |
| `properties` | `idx_prop_deleted_location` | `(deleted_at, city, state, zip_code)` | `BTREE` | Filtros geográficos por ciudad, estado y código postal (Minneapolis / expansión futura). |
| `properties` | `idx_prop_deleted_specs` | `(deleted_at, bedrooms, bathrooms, area_sqm)` | `BTREE` | Filtrado por características físicas estructuradas. |
| `properties` | `ft_prop_address_desc` | `(address, original_description)` | `FULLTEXT` | Búsqueda textual rápida por dirección o palabras clave en descripciones originales. |
| `comparables` | `idx_comp_property_deleted` | `(property_id, deleted_at, sale_date)` | `BTREE` | Carga de comparables activos de una propiedad ordenados por fecha de venta más reciente. |
| `comparables` | `idx_comp_property_price` | `(property_id, deleted_at, sale_price)` | `BTREE` | Cálculo de precio promedio/mediano de comparables para validar ARV. |
| `property_status_histories` | `idx_psh_property_changed` | `(property_id, changed_at)` | `BTREE` | Línea de tiempo de negociación de una propiedad. |
| `ai_extractions` | `idx_ai_property_status` | `(property_id, status, created_at)` | `BTREE` | Historial de extracciones IA asociadas a una propiedad. |
| `ai_extractions` | `idx_ai_user_created` | `(user_id, created_at)` | `BTREE` | Monitoreo de uso por analista y latencia del proveedor. |
| `audit_logs` | `idx_audit_entity` | `(auditable_type, auditable_id, created_at)` | `BTREE` | Consulta de auditoría por entidad específica (ej. historial de cambios de `Property #42`). |
| `audit_logs` | `idx_audit_user_action` | `(user_id, action, created_at)` | `BTREE` | Revisión de actividad por usuario y tipo de evento. |
| `evaluation_sessions` | `idx_eval_sessions_status` | `(status, evaluator_id, created_at)` | `BTREE` | Listado de sesiones de evaluación activas o completadas. |
| `evaluation_results` | `uk_eval_session_case_method` | `(evaluation_session_id, reference_case_code, method)` | `UNIQUE` | Evita duplicar el mismo caso de referencia bajo el mismo método en una sesión y acelera el pareo `manual` vs. `ai_assisted`. |
| `evaluation_results` | `idx_eval_results_session_method` | `(evaluation_session_id, method)` | `BTREE` | Agregaciones comparativas (tiempo promedio, tasa de acierto y reducción de errores por método). |

### 6.2 Hipótesis de Rendimiento y Verificación con `EXPLAIN`

- **Hipótesis medible:** Con 25.000 propiedades y 100.000 comparables, las consultas paginadas de listado con filtro por estado (`idx_prop_deleted_status_created`) y la carga de comparables por propiedad (`idx_comp_property_deleted`) deben ejecutarse con acceso `ref` o `range` sin *Full Table Scan* (`type != ALL`) y latencia de base de datos `< 50 ms` en p95.
- **Verificación:** Al ejecutar migraciones y *seeders* sintéticos de carga, validar planes con `EXPLAIN ANALYZE` sobre las 5 consultas críticas.

---

## 7. Control de Concurrencia Optimista y Transacciones

### 7.1 Concurrencia Optimista en `properties`

Para erradicar las sobrescrituras silenciosas que ocurrían en Excel/Google Drive cuando dos analistas editaban la misma propiedad simultáneamente, se implementa **bloqueo optimista** mediante `properties.version`:

1. Al abrir el formulario de edición, el cliente recibe el valor actual de `version` (ej. `version = 3`).
2. Al guardar cambios, la sentencia `UPDATE` incluye el predicado de versión e incrementa atómicamente el contador:

```sql
UPDATE properties
SET
  offer_price = :offer_price,
  negotiation_status_id = :new_status_id,
  analyst_notes = :analyst_notes,
  updated_by = :current_user_id,
  version = version + 1,
  updated_at = CURRENT_TIMESTAMP
WHERE id = :property_id
  AND version = :expected_version
  AND deleted_at IS NULL;
```

3. Si `ROW_COUNT() = 0`, otro analista modificó el registro entre la lectura y la escritura: la aplicación devuelve `HTTP 409 Conflict` (o redirección con alerta de conflicto) para que el usuario resuelva el conflicto de forma explícita.

### 7.2 Unidades Transaccionales Críticas (`ACID`)

| Flujo operativo | Tablas involucradas en la misma transacción | Regla de consistencia |
|---|---|---|
| **Alta de propiedad asistida por IA** | `properties` + `property_status_histories` + `ai_extractions` + `audit_logs` | Atomicidad total (`ROLLBACK` si falla cualquier paso). |
| **Cambio de estado de negociación** | `properties` (con chequeo de `version`) + `property_status_histories` + `audit_logs` | Todo cambio de estado queda reflejado en historial y auditoría. |
| **Registro/edición de comparable** | `comparables` + `audit_logs` | Trazabilidad completa de soportes del ARV. |
| **Cierre de sesión de evaluación** | `evaluation_sessions` + `audit_logs` | Cierre consistente de resultados pareados. |

---

## 8. Estrategia de Migraciones, Retención, Respaldo y Recuperación

### 8.1 Orden de Migraciones
1. `roles` -> 2. `users` -> 3. `negotiation_statuses` -> 4. `properties` -> 5. `comparables` -> 6. `property_status_histories` -> 7. `ai_extractions` -> 8. `audit_logs` -> 9. `evaluation_sessions` -> 10. `evaluation_results`.

### 8.2 Políticas de Retención de Datos

| Tabla / Grupo | Retención recomendada | Estrategia |
|---|---|---|
| `properties`, `comparables`, `property_status_histories` | Activos indefinidamente; eliminados lógicamente retenidos mínimo 12 meses | *Soft delete* + exportación histórica previa a purga física. |
| `ai_extractions` | 12 a 24 meses | Trazabilidad de desempeño del modelo. |
| `audit_logs` | Mínimo 24 meses (inmutable) | Archivado anual comprimido. |
| `evaluation_sessions`, `evaluation_results` | Permanente durante vigencia académica | Evidencia empírica del informe antes/después (OE-4). |

### 8.3 Respaldo (*Backup*) y Recuperación Verificable

- **Respaldo lógico diario:** `mysqldump --single-transaction --routines --triggers --hex-blob --set-gtid-purged=OFF` comprimido con `gzip`.
- **PITR:** Habilitar `binlog` en formato `ROW` (`7 días`).
- **Objetivos:** `RPO <= 24 h`, `RTO <= 1 h`, con prueba mensual de restauración.

---

## 9. Riesgos, Supuestos y Validaciones Pendientes

| Tipo | Descripción | Mitigación |
|---|---|---|
| **Validación pendiente** | Los 7 estados de `negotiation_statuses` son una propuesta técnica. | Validar con analistas de Ardila Property antes de producción. |
| **Supuesto de dominio** | Precios en `USD` y áreas de origen en `sqft`. | Almacenamiento dual (`area_value`/`area_unit` + `area_sqm`). |
| **Protección de datos (Ley 1581 de 2012)** | Confidencialidad de datos personales. | Solo datos públicos y sintéticos en desarrollo/pruebas. |
| **Disponibilidad API IA** | Fallos de red o límites de cuota del proveedor. | `status = 'failed'`, `error_message` y degradación total al flujo manual. |
