# Especificación de Requerimientos de Software (SRS)

## 1. Información General del Proyecto

| Campo | Detalle |
|---|---|
| **Proyecto** | Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026 |
| **Código de Propuesta** | `65-2026-273` |
| **Institución** | Unidades Tecnológicas de Santander (UTS) — Facultad de Ciencias Naturales e Ingenierías (FCNI) |
| **Programa Académico** | Tecnología en Desarrollo de Sistemas Informáticos (Bucaramanga) |
| **Grupo de Investigación** | GRUPO GRIIS — Línea de Arquitectura y Diseño de Software |
| **Modalidad** | Desarrollo Tecnológico — Desarrollo de Software |
| **Empresa Caso de Aplicación** | Ardila Property (mercado inmobiliario de Minneapolis, EE. UU.) |
| **Documento Fuente Base** | Formato Institucional `F-DC-124` (Propuesta aprobada — Acta No. 25, 13/10/2026) |
| **Versión del Documento** | 1.0 |
| **Estado General** | En desarrollo |

> [!IMPORTANT]
> **Privacidad de la documentación:** En cumplimiento de buenas prácticas de protección de datos y de la Ley 1581 de 2012, este documento omite datos personales sensibles de estudiantes, docentes o analistas.

---

## 2. Propósito, Alcance y Clasificación de Fuentes

El presente documento especifica los requerimientos funcionales (RF) y no funcionales (RNF) del sistema web destinado a centralizar el registro, organización, consulta y análisis de propiedades inmobiliarias **On Market** y sus **propiedades comparables (Comps)** en Ardila Property, integrando una API de Inteligencia Artificial existente con alcance estrictamente acotado a la extracción de atributos textuales.

### Clasificación explícita del origen de cada requerimiento
1. **Derivado de `F-DC-124.doc`:** Requerimiento sustentado directamente en la descripción del problema, justificación, objetivos (general y OE-1 a OE-4), resultados esperados, plan de actividades o consideraciones éticas de la propuesta `65-2026-273`.
2. **Propuesta técnica complementaria:** Funcionalidad adicional propuesta por el equipo técnico para fortalecer la operatividad, usabilidad o gobierno del sistema. Las que impactan el proceso de negocio de Ardila Property quedan marcadas como **pendientes de validación** con la empresa.

---

## 3. Actores del Sistema

| Actor | Descripción | Origen |
|---|---|---|
| **Analista Inmobiliario** | Usuario operativo de Ardila Property que registra, consulta, filtra y analiza propiedades On Market y sus comparables, utiliza la extracción asistida por IA con revisión humana y actualiza el estado de negociación. | `F-DC-124.doc` (Descripción del problema, Presupuesto, Consideraciones éticas) |
| **Administrador del Sistema** | Usuario con privilegios de administración de cuentas, roles, catálogos, auditoría y configuración de sesiones de evaluación académica. | Propuesta técnica complementaria *(pendiente de validación con Ardila Property)* |
| **Evaluador Académico / Investigador** | Rol funcional (puede coincidir con Administrador) encargado de ejecutar y consultar el Módulo 9 de evaluación comparativa (manual vs. asistido por IA) y exportar métricas de desempeño. | `F-DC-124.doc` (OE-4, Resultados esperados) |
| **API Externa de IA (Actor Externo)** | Servicio externo de Procesamiento de Lenguaje Natural (NLP) consumido por el backend únicamente para extraer 6 atributos desde la descripción textual de una vivienda. | `F-DC-124.doc` (Objetivo General, OE-3) |

---

## 4. Requerimientos Funcionales (RF)

### 4.1. Requerimientos directamente derivados de `F-DC-124.doc`

| ID | Nombre | Descripción | Fuente en `F-DC-124.doc` | Prioridad | Dependencias | Criterios de Aceptación | Estado |
|---|---|---|---|---|---|---|---|
| **RF-01** | Autenticación de usuarios y gestión de sesión | Permitir el inicio y cierre de sesión mediante correo y contraseña, recuperación de contraseña y gestión de perfil, restringiendo el acceso operativo a usuarios autenticados. | Consideraciones Éticas ("controles de acceso por usuario") | Alta | RNF-01 | Credenciales válidas otorgan acceso según rol; credenciales inválidas devuelven error genérico; sesiones expiradas redirigen a login. | Pendiente |
| **RF-02** | Consentimiento informado y cumplimiento Ley 1581 de 2012 | Garantizar tratamiento ético de datos personales en pruebas y reportes académicos conforme a la Ley 1581 de 2012 (principios de beneficencia, no maleficencia, autonomía y justicia). | Consideraciones Éticas (Ley 1581 de 2012) | Alta | RF-01, RNF-02 | Reportes académicos anonimizados, sin datos personales reales en semillas/pruebas y aviso de tratamiento de datos visible. | Pendiente |
| **RF-03** | Registro estructurado de propiedades On Market | Permitir crear registros de propiedades On Market capturando: dirección, ciudad, estado, código postal, precio publicado (USD), precio de oferta (USD), ARV (USD), impuestos/taxes (USD), deuda (USD), estado de negociación, descripción original, enlace, observaciones y atributos físicos (área, unidad, dormitorios, baños, garaje, condición). | Descripción del problema; Objetivo General; Resultados esperados | Alta | RF-01, RNF-03 | Al guardar con campos obligatorios válidos, la propiedad persiste en BD con `version = 1`, auditoría de autoría y formato monetario `DECIMAL(12,2)` en USD. | Pendiente |
| **RF-04** | Edición controlada de propiedades con concurrencia optimista | Permitir actualizar una propiedad verificando el número de versión (`version`) para impedir sobrescrituras silenciosas cuando dos analistas editan simultáneamente. | Descripción del problema ("sobrescribirse, o modificarse sin control"); Justificación | Alta | RF-03, RNF-04 | Si `version` coincide, se actualiza e incrementa `version`; si difiere, se rechaza el guardado con alerta clara de conflicto sin perder los datos editados. | Pendiente |
| **RF-05** | Consulta de detalle y archivado lógico de propiedades | Permitir visualizar la ficha completa de una propiedad y archivarla mediante eliminación lógica (`deleted_at`) sin borrar físicamente registros históricos ni comparables vinculados. | Descripción del problema ("los datos suelen perderse"); Justificación | Alta | RF-03 | Una propiedad archivada deja de mostrarse en el listado activo por defecto, permaneciendo trazable en auditoría. | Pendiente |
| **RF-06** | Gestión CRUD de propiedades comparables (Comps) | Permitir registrar, consultar, editar y desvincular controladamente múltiples propiedades comparables asociadas a una propiedad On Market (dirección, precio de venta, área, dormitorios, baños, garaje, condición, fecha de venta, distancia, enlace fuente y notas). | Descripción del problema ("junto con las propiedades comparables"); Objetivo General; Resultados esperados | Alta | RF-03 | Todo comparable pertenece obligatoriamente a una propiedad On Market válida; las operaciones reflejan cambios inmediatos en la ficha padre. | Pendiente |
| **RF-07** | Vista comparativa entre propiedad On Market y sus comparables | Presentar una tabla comparativa lado a lado entre la propiedad On Market (precio, ARV, área, dormitorios, baños, garaje, condición) y sus comparables vinculados, mostrando precios y diferencias. | Descripción del problema; Objetivo General | Alta | RF-03, RF-06 | La vista muestra propiedad principal y comparables activos alineados con diferencias de precio y enlace a la fuente original, sin valoración automática por IA. | Pendiente |
| **RF-08** | Extracción estructurada de atributos mediante API de IA (NLP) | Enviar la descripción textual (español o inglés) a una API de IA existente para extraer exclusivamente: área, unidad de medida, dormitorios, baños, garaje y condición de la vivienda en formato JSON validado. | OE-3; Resultados esperados; Plan de actividades | Alta | RF-03, RNF-07 | Dada una descripción textual, la API retorna un JSON validado con los 6 campos permitidos, sin emitir valoraciones ni recomendaciones de inversión. | Pendiente |
| **RF-09** | Revisión humana obligatoria previa al guardado de datos de IA | Mostrar los valores extraídos por IA en una vista previa editable, exigiendo revisión y confirmación explícita del analista sin sobrescribir campos existentes sin autorización, diferenciando `extracted_payload` de `confirmed_payload`. | Justificación (IA de alcance acotado sin decisiones autónomas); OE-3 | Alta | RF-08, RNF-08 | Ningún resultado de IA se persiste en `properties` sin confirmación humana explícita; se registra traza completa en `ai_extractions`. | Pendiente |
| **RF-10** | Manejo de datos ausentes (`null`) y degradación manual ante fallo de IA | Garantizar que atributos no mencionados retornen `null` (sin inventar valores) y que ante fallo, timeout o falta de API Key, el registro manual siga funcionando al 100 %. | Justificación; OE-3 | Alta | RF-08, RNF-07 | Campos ausentes muestran `null` ("No especificado"); ante fallo de API se registra error y el formulario manual permanece operativo. | Pendiente |
| **RF-11** | Búsqueda y filtrado multicriterio de propiedades On Market | Permitir buscar por dirección y filtrar por estado de negociación, rango de precios, rango de fechas y características (dormitorios, baños, condición). | Descripción del problema ("filtrar las propiedades que pasan de contacto y oferta"); Justificación; Objetivo General | Alta | RF-03 | La combinación de filtros retorna exactamente las propiedades activas coincidentes con opción de limpiar filtros. | Pendiente |
| **RF-12** | Ordenamiento y paginación del listado de propiedades | Permitir ordenar resultados (fecha, precio, ARV, oferta, dirección) y navegar mediante paginación en servidor. | Justificación ("acceso más rápido y ordenado", "alto volumen de propiedades diariamente") | Media | RF-11, RNF-05 | Paginación y ordenamiento conservan filtros activos y responden ágilmente. | Pendiente |
| **RF-13** | Gestión del estado de negociación de la propiedad | Permitir asignar y actualizar el estado de negociación de cada oportunidad de compra dentro del flujo operativo. | Descripción del problema ("estado de la negociación", "pasan de contacto y oferta") | Alta | RF-03, RF-04 | El cambio de estado se valida con concurrencia optimista y se refleja inmediatamente en listados y KPIs. | Pendiente |
| **RF-14** | Historial auditable de cambios de estado y modificaciones críticas | Registrar automáticamente cada cambio de estado (usuario, fecha, estado anterior, estado nuevo, notas) y las modificaciones relevantes en una bitácora inmutable. | Descripción del problema ("modificarse sin control"); Justificación | Alta | RF-13, RNF-08 | Cada cambio de estado inserta registro inmutable en `property_status_histories` y `audit_logs`. | Pendiente |
| **RF-15** | Ejecución de pruebas comparativas (Módulo 9: Manual vs. Asistido por IA) | Proveer un módulo académico para gestionar sesiones de evaluación con casos de referencia verificados manualmente (*ground truth*), registrando tiempos, campos evaluados, aciertos, errores, omisiones y correcciones para método manual vs. asistido por IA. | OE-4; Resultados esperados; Plan de actividades | Alta | RF-03, RF-08, RF-09 | El sistema registra sesiones y resultados pareados (`manual` y `ai_assisted`) con sus tiempos y conteos verificados. | Pendiente |
| **RF-16** | Cálculo de métricas y reporte académico antes/después (Módulo 9) | Calcular automáticamente porcentaje de campos correctamente extraídos, reducción porcentual de tiempo y reducción porcentual de errores a partir de datos reales registrados en la sesión. | OE-4 ("porcentaje de campos correctamente extraídos y reducción de errores"); Resultados esperados | Alta | RF-15 | Las métricas se calculan con las fórmulas definidas en `CRITERIOS_ACEPTACION.md` sin inventar resultados no demostrados. | Pendiente |

---

### 4.2. Funcionalidades de Propuesta Técnica Complementaria

| ID | Nombre | Descripción | Fuente | Prioridad | Dependencias | Criterios de Aceptación | Estado |
|---|---|---|---|---|---|---|---|
| **RF-17** | Gestión de roles y permisos diferenciados (Administrador / Analista) | Control de acceso basado en roles (RBAC) separando Administrador (usuarios, permisos, auditoría, configuración) y Analista Inmobiliario (propiedades, comparables, IA, seguimiento). | Propuesta técnica complementaria *(pendiente de validación con Ardila Property)* | Alta | RF-01 | Un Analista recibe HTTP 403 al intentar gestionar usuarios; un Administrador administra cuentas y permisos. | Pendiente |
| **RF-18** | Catálogo de 7 estados de negociación | Estandarizar los estados: `Registrada`, `En análisis`, `En contacto`, `Oferta realizada`, `En negociación`, `Descartada`, `Cerrada`. | Propuesta técnica complementaria *(pendiente de validación con Ardila Property)* | Alta | RF-13, RF-14 | Solo se aceptan estados del catálogo `negotiation_statuses`, con historial completo de transiciones. | Pendiente |
| **RF-19** | Dashboard operativo con indicadores reales | Panel administrativo con métricas reales de BD: total propiedades, propiedades por estado, analizadas, en negociación, total comparables, registros recientes, actividad reciente e indicadores de extracción IA (Chart.js). | Propuesta técnica complementaria | Alta | RF-03, RF-06, RF-08, RF-13 | Todos los KPIs y gráficos consultan datos reales de BD (cero valores estáticos simulados). | Pendiente |
| **RF-20** | Reportes y exportación a CSV / Excel | Reportes filtrables de propiedades registradas y de extracciones mediante IA, con exportación a CSV compatible con Excel (UTF-8 BOM). | Propuesta técnica complementaria *(inspirada en Iza Cando, 2026 citado en F-DC-124)* | Media | RF-11, RF-08 | La exportación genera archivo válido con los datos filtrados reales y registra evento de auditoría. | Pendiente |
| **RF-21** | Conversión bidireccional `sq ft` ↔ `m²` | Conservar valor y unidad original (`sqft` o `sqm`) y calcular automáticamente la equivalencia normalizada en `m²` (`1 sq ft = 0.092903 m²`). | Propuesta técnica complementaria (dominio Minneapolis vs. F-DC-124) | Alta | RF-03, RF-08 | Al registrar `1500 sq ft` se conserva `1500 sqft` y se almacena `139.35 m²`, visualizando ambas unidades. | Pendiente |
| **RF-22** | Internacionalización de interfaz (i18n ES / EN) | Soporte de interfaz en Español (idioma inicial académico) e Inglés mediante selector persistente en sesión/usuario. | Propuesta técnica complementaria | Media | RF-01 | Menús, encabezados, etiquetas y mensajes clave cambian entre ES y EN sin pérdida de contexto. | Pendiente |

---

## 5. Requerimientos No Funcionales (RNF)

| ID | Nombre | Descripción | Fuente | Prioridad | Dependencias | Criterios de Aceptación | Estado |
|---|---|---|---|---|---|---|---|
| **RNF-01** | Seguridad de autenticación y contraseñas | Contraseñas cifradas con bcrypt/Argon2, protección CSRF, XSS, SQL Injection, asignación masiva y rate limiting. | `F-DC-124.doc` (Consideraciones Éticas) | Alta | RF-01 | Pruebas automatizadas verifican protección de rutas, hashing y rechazo de accesos no autorizados. | Pendiente |
| **RNF-02** | Privacidad y cumplimiento Ley 1581 de 2012 | Secretos en `.env` excluido de Git; uso exclusivo de datos públicos o sintéticos en desarrollo; sin datos personales del F-DC-124 en la app. | `F-DC-124.doc` (Consideraciones Éticas) | Alta | RF-02 | `.env` en `.gitignore`; cero datos personales del documento en seeders o vistas. | Pendiente |
| **RNF-03** | Integridad relacional y precisión monetaria | MySQL 8.4 con claves foráneas, índices, transacciones ACID y `DECIMAL(12,2)` en USD. | `F-DC-124.doc` (OE-2) | Alta | RF-03, RF-06 | Migraciones reversibles con FKs e índices verificados; sin pérdida de precisión decimal. | Pendiente |
| **RNF-04** | Concurrencia optimista | Columna `version` en `properties` verificada atómicamente en cada actualización. | `F-DC-124.doc` (Descripción del problema) | Alta | RF-04 | Prueba automatizada de edición concurrente confirma rechazo controlado del segundo escritor. | Pendiente |
| **RNF-05** | Rendimiento y timeouts controlados | Consultas paginadas indexadas (< 2 s) y timeouts explícitos en API de IA (<= 15 s) con estados de carga. | `F-DC-124.doc` (Justificación) | Alta | RF-08, RF-11, RF-12 | Paginación e índices activos; timeout HTTP configurado en adaptadores IA. | Pendiente |
| **RNF-06** | Usabilidad, accesibilidad y diseño responsive | Interfaz empresarial inmobiliaria, responsive (móvil/tablet/escritorio), navegable por teclado y con contraste adecuado. | `F-DC-124.doc` (Estado del arte, Justificación) | Alta | Vistas UI | Verificación visual y responsive en navegador real con capturas en `docs/evidence/`. | Pendiente |
| **RNF-07** | Desacople y resiliencia del módulo IA | Contrato `PropertyDescriptionExtractorInterface`, validación estricta de esquema, prevención de prompt injection y fallback manual. | `F-DC-124.doc` (OE-2, OE-3) | Alta | RF-08, RF-10 | Proveedor intercambiable por configuración; fallos externos capturados sin caída del sistema. | Pendiente |
| **RNF-08** | Auditoría inmutable | Registro de creación, edición, archivo, cambios de estado, confirmaciones IA y errores de integración. | `F-DC-124.doc` (Justificación) | Alta | RF-09, RF-14 | `audit_logs` registra eventos con usuario, fecha y valores anteriores/nuevos. | Pendiente |
| **RNF-09** | Mantenibilidad y portabilidad | Monolito modular Laravel 12, principios SOLID, PSR-12 (Laravel Pint) y adaptabilidad al mercado colombiano. | `F-DC-124.doc` (Justificación, OE-2) | Media | Todo el código | Código formateado con Pint y arquitectura documentada. | Pendiente |
| **RNF-10** | Preparación para producción | Assets compilados con Vite, `APP_DEBUG=false` documentado, HTTPS, Nginx/PHP-FPM, logs y respaldos MySQL. | Propuesta técnica complementaria | Alta | Fase 8 | Manuales de instalación y despliegue reproducibles y verificados. | Pendiente |
