# Historias de Usuario Priorizadas

| Campo | Detalle |
|---|---|
| **Proyecto** | Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026 |
| **Código de Propuesta** | `65-2026-273` (UTS — Tecnología en Desarrollo de Sistemas Informáticos — FCNI / GRUPO GRIIS) |
| **Empresa Caso de Aplicación** | Ardila Property (Minneapolis, EE. UU.) |
| **Versión** | 1.0 |

---

## Módulo 1 (M1): Autenticación, Usuarios y Control de Acceso

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-01** | Inicio y cierre de sesión seguro | **Como** Analista Inmobiliario, **quiero** iniciar y cerrar sesión con credenciales seguras y gestionar mi perfil/contraseña, **para** acceder de forma protegida a la plataforma de Ardila Property. | Alta | `F-DC-124.doc` | RF-01, RNF-01 |
| **HU-02** | Cumplimiento ético Ley 1581 de 2012 | **Como** Analista participante, **quiero** que mis datos y las pruebas académicas respeten la Ley 1581 de 2012 y utilicen datos autorizados/anonimizados, **para** proteger la privacidad. | Alta | `F-DC-124.doc` | RF-02, RN-16 |
| **HU-03** | Administración de usuarios y roles (RBAC) | **Como** Administrador, **quiero** crear, activar/desactivar cuentas y asignar roles (`Administrador`, `Analista Inmobiliario`), **para** controlar permisos según mínimo privilegio. | Alta | Propuesta complementaria *(validar)* | RF-17, RNF-01 |

## Módulo 2 (M2): Dashboard Operativo

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-04** | Panel administrativo con indicadores reales | **Como** Analista o Administrador, **quiero** visualizar indicadores reales de propiedades totales, por estado, analizadas, en negociación, comparables, actividad reciente y métricas de extracción IA, **para** monitorear la operación diaria. | Alta | Propuesta complementaria | RF-19 |

## Módulo 3 (M3): Gestión de Propiedades On Market

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-05** | Registro estructurado de propiedad On Market | **Como** Analista Inmobiliario, **quiero** registrar propiedades On Market con dirección, ciudad/estado/ZIP, precios en USD (publicado, oferta, ARV, taxes, deuda), características físicas (`sqft`/`sqm`), enlace, estado y observaciones, **para** reemplazar las hojas de cálculo compartidas. | Alta | `F-DC-124.doc` | RF-03, RF-21, RN-07..RN-12 |
| **HU-06** | Edición con control de concurrencia optimista | **Como** Analista Inmobiliario, **quiero** que el sistema detecte si otro analista editó la misma propiedad mientras yo la modificaba, **para** evitar sobrescrituras silenciosas. | Alta | `F-DC-124.doc` | RF-04, RNF-04, RN-13 |
| **HU-07** | Consulta detallada y archivado lógico | **Como** Analista Inmobiliario, **quiero** consultar la ficha completa de una propiedad y archivarla lógicamente sin eliminar registros históricos, **para** evitar pérdidas accidentales de información. | Alta | `F-DC-124.doc` | RF-05, RN-14 |

## Módulo 4 (M4): Propiedades Comparables

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-08** | CRUD de propiedades comparables | **Como** Analista Inmobiliario, **quiero** registrar, editar, consultar y desvincular propiedades comparables asociadas a una propiedad principal, **para** respaldar mi análisis de mercado. | Alta | `F-DC-124.doc` | RF-06, RN-11 |
| **HU-09** | Tabla comparativa lado a lado | **Como** Analista Inmobiliario, **quiero** comparar en tabla las características, precios, diferencias y enlaces fuente entre la propiedad On Market y sus comparables, **para** tomar mis propias decisiones sin valoración automática de IA. | Alta | `F-DC-124.doc` | RF-07, RN-02, RN-11 |

## Módulo 5 (M5): Inteligencia Artificial (Extracción NLP)

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-10** | Extracción estructurada desde descripción | **Como** Analista Inmobiliario, **quiero** pegar la descripción de un anuncio (en inglés o español) y extraer automáticamente área, unidad, dormitorios, baños, garaje y condición, **para** agilizar el registro sin que la IA valore ni recomiende compra. | Alta | `F-DC-124.doc` | RF-08, RN-01..RN-03, RN-06 |
| **HU-11** | Vista previa editable y confirmación humana | **Como** Analista Inmobiliario, **quiero** revisar, ajustar y confirmar explícitamente qué campos extraídos aplicar al formulario sin sobrescribir campos existentes sin permiso, **para** mantener el control humano. | Alta | `F-DC-124.doc` | RF-09, RN-04, RN-05 |
| **HU-12** | Valores `null` y degradación manual ante fallos | **Como** Analista Inmobiliario, **quiero** que datos ausentes aparezcan como vacíos (`null`) y que si la API de IA falla o no hay credenciales pueda continuar manualmente, **para** no detener la operación. | Alta | `F-DC-124.doc` | RF-10, RN-03, RNF-07 |

## Módulo 6 (M6): Seguimiento de Negociaciones

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-13** | Actualización de estado e historial inmutable | **Como** Analista Inmobiliario, **quiero** cambiar el estado de negociación entre los 7 estados propuestos dejando registro automático de usuario, fecha, estado anterior, estado nuevo y notas, **para** tener trazabilidad completa. | Alta | `F-DC-124.doc` + Propuesta complementaria *(validar estados)* | RF-13, RF-14, RF-18, RN-15 |

## Módulo 7 (M7): Consultas, Reportes e Internacionalización

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-14** | Búsqueda, filtros, ordenamiento y paginación | **Como** Analista Inmobiliario, **quiero** buscar por dirección y filtrar por estado, rango de precios, fechas y características con ordenamiento y paginación, **para** filtrar rápidamente oportunidades de compra. | Alta | `F-DC-124.doc` | RF-11, RF-12, RNF-05 |
| **HU-15** | Reportes y exportación CSV/Excel | **Como** Analista o Administrador, **quiero** consultar reportes de propiedades y de extracciones IA y exportarlos a CSV compatible con Excel, **para** compartir informes estructurados. | Media | Propuesta complementaria | RF-20, RNF-08 |
| **HU-16** | Cambio de idioma ES / EN | **Como** Analista Inmobiliario, **quiero** alternar la interfaz entre español e inglés, **para** trabajar cómodamente con publicaciones de Minneapolis y la presentación académica. | Media | Propuesta complementaria | RF-22 |

## Módulo 8 (M8): Auditoría

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-17** | Consulta de bitácora de auditoría | **Como** Administrador, **quiero** consultar los eventos de creación, edición, archivo, cambios de estado, confirmaciones IA y errores de integración, **para** supervisar la integridad de los datos. | Alta | `F-DC-124.doc` | RF-14, RNF-08 |

## Módulo 9 (M9): Evaluación Académica

| ID | Título | Historia de Usuario | Prioridad | Origen | RF / RN |
|---|---|---|---|---|---|
| **HU-18** | Sesiones y métricas comparativas Manual vs. IA | **Como** Evaluador Académico, **quiero** crear sesiones de evaluación con casos de referencia verificados manualmente, registrar tiempos y errores del método manual y del método asistido por IA, y obtener el % de extracción correcta, reducción de tiempo y reducción de errores, **para** sustentar objetivamente el Objetivo Específico 4. | Alta | `F-DC-124.doc` (OE-4) | RF-15, RF-16, RN-18 |
