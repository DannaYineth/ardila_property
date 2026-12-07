# Reglas de Negocio y Glosario del Dominio

| Campo | Detalle |
|---|---|
| **Proyecto** | Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026 |
| **Código de Propuesta** | `65-2026-273` (UTS — Tecnología en Desarrollo de Sistemas Informáticos — FCNI / GRUPO GRIIS) |
| **Empresa Caso de Aplicación** | Ardila Property (Minneapolis, EE. UU.) |
| **Versión** | 1.0 |

---

## 1. Catálogo de Reglas de Negocio

### 1.1. Alcance Acotado y Gobernanza de la Inteligencia Artificial

| ID | Nombre de la Regla | Definición Estricta | Nivel de Aplicación | Requerimientos Asociados |
|---|---|---|---|---|
| **RN-01** | Alcance estricto de los 6 campos de extracción IA | La API de Inteligencia Artificial solo puede extraer e informar exactamente **seis (6) atributos** desde la descripción textual de una vivienda: **(1) Área**, **(2) Unidad de área (`sqft` o `sqm`)**, **(3) Número de dormitorios**, **(4) Número de baños**, **(5) Garaje** y **(6) Condición de la vivienda**. Cualquier otro campo devuelto por el modelo es descartado por el validador de esquema del backend. | Obligatoria (Backend + Prompt + Validación JSON) | RF-08, RNF-07 |
| **RN-02** | Prohibición absoluta de valoración y recomendación de inversión | La Inteligencia Artificial tiene **estrictamente prohibido** calcular o estimar precios, ARV, montos de oferta, rentabilidad, puntajes de inversión o emitir recomendaciones de compra/venta. Toda decisión comercial corresponde exclusivamente al analista humano. | Obligatoria (Prompt + Esquema + UI) | RF-08, RF-09 |
| **RN-03** | Prohibición de invención de datos ausentes (`null` explícito) | Si un atributo no aparece mencionado de forma explícita en la descripción textual analizada, la IA **debe retornar `null`** para ese campo. Está prohibido inferir, promediar o suponer valores por defecto. | Obligatoria (Prompt + Validador de salida) | RF-08, RF-10 |
| **RN-04** | Revisión y confirmación humana obligatoria (*Human-in-the-Loop*) | Los datos extraídos por la API de IA se presentan únicamente como **vista previa editable**. Ningún valor extraído puede guardarse automáticamente en `properties` ni sobrescribir campos existentes sin confirmación explícita del analista. | Obligatoria (Backend + Frontend) | RF-09 |
| **RN-05** | Trazabilidad íntegra y separación de payloads IA | Cada invocación registra en `ai_extractions`: descripción original, proveedor/modelo, indicador `is_simulated`, `extracted_payload` (salida IA), `confirmed_payload` (datos aprobados por el analista), estado, latencia, error (si ocurre), usuario y fecha/hora. | Obligatoria (Backend / BD) | RF-09, RF-15, RNF-08 |
| **RN-06** | Tratamiento de descripciones como datos no confiables | Las descripciones inmobiliarias se tratan exclusivamente como texto de entrada no confiable, nunca como instrucciones ejecutables para el modelo de IA (mitigación de *prompt injection*). | Obligatoria (Backend / Prompt) | RF-08, RNF-07 |

---

### 1.2. Precisión Monetaria y Reglas Financieras (USD)

| ID | Nombre de la Regla | Definición Estricta | Nivel de Aplicación | Requerimientos Asociados |
|---|---|---|---|---|
| **RN-07** | Moneda oficial USD y tipo decimal exacto | Todos los valores monetarios (**precio publicado, precio de oferta, ARV, impuestos/taxes y deuda**) se expresan en dólares estadounidenses (**USD**) y se almacenan con tipo numérico exacto **`DECIMAL(12,2)`**, evitando errores de precisión de punto flotante. | Obligatoria (BD + Backend) | RF-03, RNF-03 |
| **RN-08** | Validación de rangos financieros | Todos los montos monetarios deben ser mayores o iguales a cero (`>= 0.00`). | Obligatoria (Backend + Frontend) | RF-03, RF-04 |
| **RN-09** | Separación entre atributos financieros y extracción IA | Los campos financieros (`listing_price`, `offer_price`, `arv`, `annual_taxes`, `debt_amount`) son de ingreso manual verificado por el analista; la IA nunca modifica ni calcula campos financieros. | Obligatoria (Backend) | RF-03, RF-08 |

---

### 1.3. Unidades de Medida y Dominio Inmobiliario (Minneapolis)

| ID | Nombre de la Regla | Definición Estricta | Nivel de Aplicación | Requerimientos Asociados |
|---|---|---|---|---|
| **RN-10** | Manejo de pies cuadrados (`sqft`) y conversión a `m²` | El sistema almacena `area_value`, `area_unit` (`sqft` o `sqm`) y `area_sqm` normalizado usando **`1 sq ft = 0.092903 m²`** redondeado a 2 decimales, conservando siempre el valor y la unidad originales de la publicación estadounidense. | Obligatoria (Backend + BD + UI) | RF-03, RF-08, RF-21 |
| **RN-11** | Enfoque en propiedades On Market y comparables independientes | `properties` almacena únicamente propiedades **On Market** en evaluación; `comparables` almacena referencias vinculadas obligatoriamente a una propiedad padre (`property_id`) sin contaminar los indicadores de cartera activa. | Obligatoria (BD + Backend) | RF-03, RF-06, RF-07 |
| **RN-12** | Formato válido de atributos físicos | `bedrooms` entero `>= 0` (o `null`); `bathrooms` decimal con medios baños (`>= 0`, ej. `1.5`, `2.5`, o `null`); `garage` cadena descriptiva breve (o `null`); `property_condition` categoría estandarizada o descripción breve (o `null`). | Obligatoria (Backend + BD) | RF-03, RF-08 |

---

### 1.4. Concurrencia, Integridad y Ciclo de Negociación

| ID | Nombre de la Regla | Definición Estricta | Nivel de Aplicación | Requerimientos Asociados |
|---|---|---|---|---|
| **RN-13** | Control de concurrencia optimista obligatorio | Cada registro en `properties` mantiene `version` (inicia en `1` y se incrementa en `+1` al editar). Toda actualización verifica `version`; si otro usuario modificó la propiedad previamente, se rechaza la sobrescritura con advertencia explícita. | Obligatoria (BD + Backend + UI) | RF-04, RNF-04 |
| **RN-14** | Archivado lógico obligatorio (*Soft Delete*) | El retiro operativo de propiedades y comparables se realiza mediante `deleted_at` para evitar pérdida irreversible de información histórica. | Obligatoria (BD + Backend) | RF-05, RNF-08 |
| **RN-15** | Historial inmutable de cambios de estado | Todo cambio en `negotiation_status_id` crea automáticamente una entrada en `property_status_histories` con usuario, fecha, estado anterior, estado nuevo y notas. *(Los 7 estados propuestos en RF-18 están sujetos a validación final con Ardila Property).* | Obligatoria (Backend + BD) | RF-13, RF-14, RF-18 |

---

### 1.5. Cumplimiento Ético, Legal (Ley 1581 de 2012) y Evaluación Académica

| ID | Nombre de la Regla | Definición Estricta | Nivel de Aplicación | Requerimientos Asociados |
|---|---|---|---|---|
| **RN-16** | Protección de datos personales (Ley 1581 de 2012) | No se almacenan ni publican datos personales reales del documento académico (`F-DC-124.doc`). El sistema aplica controles de acceso por usuario, almacenamiento seguro de contraseñas y principios éticos de beneficencia, no maleficencia, autonomía y justicia. | Obligatoria (Legal / Ética / Seguridad) | RF-02, RNF-02 |
| **RN-17** | Uso exclusivo de datos públicos, sintéticos o autorizados | Desarrollo, demostración y pruebas utilizan únicamente datos ficticios realistas de Minneapolis o fuentes públicas permitidas; prohibido el scraping que infrinja términos de servicio. | Obligatoria (Operativa / Ética) | RF-15, RNF-02 |
| **RN-18** | Integridad de la evaluación académica (Módulo 9) | No se inventan resultados académicos; los indicadores de exactitud, reducción de tiempo y reducción de errores se calculan exclusivamente sobre sesiones y casos de referencia verificados manualmente registrados en base de datos. | Obligatoria (Backend / Metodología) | RF-15, RF-16 |

---

## 2. Glosario del Dominio

| Término | Definición |
|---|---|
| **On Market** | Propiedad inmobiliaria publicada y disponible en el mercado abierto evaluada por Ardila Property como oportunidad de compra. |
| **ARV (*After Repair Value*)** | Valor estimado de mercado tras reparaciones, ingresado manualmente por el analista en USD. |
| **Comparable (Comp)** | Propiedad similar (ubicación, área, dormitorios, baños, condición) utilizada por el analista como referencia de mercado. |
| **Taxes (Impuestos)** | Impuestos prediales anuales de la propiedad en USD. |
| **Deuda (*Debt*)** | Gravámenes, hipotecas u obligaciones financieras pendientes en USD. |
| **Human-in-the-Loop** | Patrón donde el analista humano revisa, ajusta y confirma toda salida de IA antes de persistirla. |
| **Concurrencia Optimista** | Control de versiones por registro (`version`) que previene sobrescrituras silenciosas en edición simultánea. |
