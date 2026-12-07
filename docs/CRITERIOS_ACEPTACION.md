# Criterios de Aceptación y Fórmulas del Módulo 9

| Campo | Detalle |
|---|---|
| **Proyecto** | Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026 |
| **Código de Propuesta** | `65-2026-273` (UTS — FCNI / GRUPO GRIIS) |
| **Empresa Caso de Aplicación** | Ardila Property (Minneapolis, EE. UU.) |
| **Versión** | 1.0 |

---

## 1. Criterios de Aceptación por Módulo (Given / When / Then)

### M1 — Autenticación, Perfil y Autorización (RBAC)
- **CA-01 (Login válido e inválido):** Given un usuario activo con credenciales válidas, When envía el formulario de login, Then accede al dashboard con sesión regenerada; con credenciales inválidas recibe error genérico sin revelar si el correo existe.
- **CA-02 (Protección de rutas y RBAC):** Given un usuario no autenticado, When accede a `/dashboard` o `/properties`, Then redirige a `/login`. Given un usuario con rol `analyst`, When intenta acceder a `/users`, Then recibe HTTP `403 Forbidden`.
- **CA-03 (Perfil y recuperación de contraseña):** Given un usuario autenticado, When actualiza su nombre/idioma/contraseña, Then los cambios persisten de forma segura; el flujo de recuperación de contraseña genera enlace de restablecimiento válido.

### M2 — Dashboard
- **CA-04 (Indicadores reales):** Given propiedades, comparables y extracciones almacenadas en BD, When el usuario abre `/dashboard`, Then todos los KPIs, tablas recientes y gráficos Chart.js reflejan conteos reales consultados desde la base de datos.

### M3 — Propiedades On Market y Concurrencia Optimista
- **CA-05 (Registro en USD y conversión `sqft <-> m²`):** Given un analista creando una propiedad con `listing_price = 245000.00` y `area_value = 1500` (`sqft`), When guarda, Then persiste con `DECIMAL(12,2)`, `area_sqm = 139.35`, `version = 1` y estado inicial registrado en historial.
- **CA-06 (Concurrencia optimista):** Given una propiedad con `version = 2` abierta por Analista A y Analista B, When Analista A guarda (pasa a `version = 3`) y luego Analista B intenta guardar enviando `version = 2`, Then el sistema rechaza la sobrescritura con alerta clara de conflicto sin perder los cambios del Analista A.
- **CA-07 (Archivado lógico):** Given una propiedad activa, When el analista la archiva, Then se asigna `deleted_at`, desaparece del listado activo y permanece registrada en `audit_logs`.

### M4 — Propiedades Comparables
- **CA-08 (CRUD y tabla comparativa):** Given una propiedad On Market activa, When el analista agrega, edita o desvincula comparables, Then los comparables quedan ligados por `property_id` FK y la ficha muestra tabla comparativa con diferencias de precio y enlace fuente, sin valoración automática por IA.

### M5 — Inteligencia Artificial (Extracción NLP)
- **CA-09 (Extracción acotada a 6 campos):** Given una descripción en inglés o español, When el analista solicita extracción IA, Then el backend retorna JSON validado con `area_value`, `area_unit`, `bedrooms`, `bathrooms`, `garage`, `property_condition` (y `null` para campos ausentes), sin precios ni recomendaciones.
- **CA-10 (Confirmación humana obligatoria):** Given una vista previa de extracción IA, When el analista no confirma, Then ningún campo de la propiedad cambia; When revisa/edita y confirma, Then se aplica solo a los campos autorizados y se guarda `confirmed_payload` separado de `extracted_payload`.
- **CA-11 (Resiliencia y modo simulado explícito):** Given ausencia de API Key en desarrollo/pruebas, When se usa `SimulatedPropertyExtractor`, Then la UI muestra explícitamente el aviso de simulación; Given fallo de API, Then se registra el error en `ai_extractions` y el formulario manual continúa operando al 100 %.

### M6 — Seguimiento de Negociaciones
- **CA-12 (Transición e historial inmutable):** Given una propiedad en estado `Registrada`, When el analista la cambia a `En análisis` con nota, Then se actualiza el estado, incrementa `version` e inserta una fila inmutable en `property_status_histories`.

### M7 — Consultas, Reportes e i18n
- **CA-13 (Filtros, orden, paginación y exportación):** Given múltiples propiedades registradas, When el analista busca por dirección y filtra por estado, rango de precios, fechas y dormitorios/baños, Then obtiene resultados paginados y exportables a CSV con codificación UTF-8.
- **CA-14 (Idioma ES/EN):** Given cualquier pantalla del sistema, When el usuario cambia el selector de idioma entre `ES` y `EN`, Then la interfaz actualiza etiquetas y navegación preservando sesión.

### M8 — Auditoría
- **CA-15 (Registro transversal):** Given creación/edición/archivo de propiedades, cambios de estado, confirmaciones IA o errores de integración, Then `audit_logs` almacena usuario, acción, entidad, valores anteriores/nuevos y marca temporal.

### M9 — Evaluación Académica
- **CA-16 (Cálculo exacto y manejo de borde):** Given una sesión de evaluación con casos pareados `manual` y `ai_assisted`, When se consultan métricas, Then se aplican las fórmulas exactas definidas abajo y ante denominadores en cero se muestra `N/A` sin error de división por cero.

---

## 2. Fórmulas Matemáticas Oficiales del Módulo 9

Sobre un conjunto de $N$ casos de referencia verificados manualmente (*ground truth*), evaluando $C_{evaluados}$ campos por sesión (por defecto 6 campos por caso: área, unidad, dormitorios, baños, garaje y condición):

### 2.1. Porcentaje de Campos Correctamente Extraídos ($E_{IA}$)

$$E_{IA} = \left( \frac{\sum C_{correctos}}{\sum C_{evaluados}} \right) \times 100$$

- **Denominador:** Total de campos evaluados en las ejecuciones asistidas por IA ($\sum C_{evaluados} > 0$; si es `0`, reportar `N/A`).

### 2.2. Reducción Porcentual del Tiempo ($R_T$)

$$R_T = \left( \frac{\bar{T}_{manual} - \bar{T}_{IA}}{\bar{T}_{manual}} \right) \times 100$$

- **Donde:** $\bar{T}_{manual}$ es el tiempo promedio en segundos del registro manual y $\bar{T}_{IA}$ el tiempo promedio en segundos del registro asistido por IA (incluyendo revisión humana).
- **Denominador:** $\bar{T}_{manual}$ (si es `0`, reportar `N/A`).

### 2.3. Reducción Porcentual de Errores ($R_E$)

$$R_E = \left( \frac{Err_{manual} - Err_{IA}}{Err_{manual}} \right) \times 100$$

- **Donde:** $Err_{manual} = \sum \text{total\_errors}_{manual}$ y $Err_{IA} = \sum \text{total\_errors}_{ai\_assisted}$.
- **Denominador:** $Err_{manual}$ (si es `0`, reportar `N/A`).
