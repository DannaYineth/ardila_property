# Plan Técnico de Desarrollo

**Proyecto:** Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026  
**Organización beneficiaria:** Ardila Property  
**Referencia académica:** Propuesta UTS — Código `65-2026-273`  
**Horizonte:** 22 semanas (alineado con el plan de actividades oficial del formato F-DC-124)  
**Versión:** 1.0  

---

## Tabla de Contenido

1. [Alineación con el Cronograma Oficial de 22 Semanas (F-DC-124)](#1-alineación-con-el-cronograma-oficial-de-22-semanas-f-dc-124)
2. [Plan Técnico Detallado en 8 Fases](#2-plan-técnico-detallado-en-8-fases)
3. [Dependencias Críticas y Ruta de Ejecución](#3-dependencias-críticas-y-ruta-de-ejecución)
4. [Protocolo de Evaluación Comparativa (Antes vs. Después)](#4-protocolo-de-evaluación-comparativa-antes-vs-después)
5. [Gestión de Riesgos Técnicos y Operativos](#5-gestión-de-riesgos-técnicos-y-operativos)
6. [Criterios de Definición de Hecho (DoD)](#6-criterios-de-definición-de-hecho-dod)

---

## 1. Alineación con el Cronograma Oficial de 22 Semanas (F-DC-124)

El formato F-DC-124 organiza el trabajo de grado en **5 macrofases académicas a lo largo de 22 semanas**. Para la ingeniería del software, esas 5 macrofases se desagregan en **8 fases técnicas incrementales**, garantizando trazabilidad directa entre entregables académicos y entregas de software verificables.

| Macrofase F-DC-124 | Semanas | Actividades del F-DC-124 | Fases Técnicas Equivalentes |
| :--- | :--- | :--- | :--- |
| **Macrofase 1: Diagnóstico y Requisitos** | S1 – S5 | Revisión bibliográfica y estado del arte; análisis del proceso actual en Excel con analistas; levantamiento de requisitos y alcance del prototipo. | **Fase 1:** Diagnóstico, Requisitos y Línea Base de Métricas. |
| **Macrofase 2: Diseño** | S5 – S9 | Diseño del modelo de datos y la arquitectura; diseño de interfaces y selección de la API de IA. | **Fase 2:** Arquitectura, Modelo Relacional y Contratos de IA.<br>**Fase 3:** Cimentación del Proyecto Laravel 12, Autenticación e i18n. |
| **Macrofase 3: Desarrollo e Integración IA** | S9 – S15 | Desarrollo de la plataforma web (base de datos, registro, consulta, comparables); integración de la API de IA (m², dormitorios, baños, garaje, condición). | **Fase 4:** Módulo Core de Propiedades On Market y Concurrencia Optimista.<br>**Fase 5:** Módulo de Comparables, Analítica y Auditoría Inmutable.<br>**Fase 6:** Módulo de Extracción IA (Contrato, Proveedores y Confirmación Humana). |
| **Macrofase 4: Pruebas y Evaluación Comparativa** | S15 – S19 | Pruebas funcionales y ajustes; evaluación comparativa frente al registro manual (tiempo y errores); informe de resultados antes y después. | **Fase 7:** QA Integral, Seguridad, Pruebas Automatizadas y Evaluación Comparativa vs. Excel. |
| **Macrofase 5: Documentación Final y Cierre** | S19 – S22 | Redacción del documento final; entrega para evaluación; sustentación y entrega final. | **Fase 8:** Despliegue Controlado, Documentación Final y Paquete de Sustentación. |

---

## 2. Plan Técnico Detallado en 8 Fases

### Fase 1: Diagnóstico, Requisitos y Línea Base (Semanas 1 – 5)
- `T1.1` Auditoría de hojas de cálculo actuales de Ardila Property.
- `T1.2` Levantamiento de requerimientos, reglas de negocio e historias de usuario (`REQUERIMIENTOS.md`, `REGLAS_NEGOCIO.md`, `HISTORIAS_USUARIO.md`).
- `T1.3` Definición de criterios de aceptación y matriz de trazabilidad (`CRITERIOS_ACEPTACION.md`, `MATRIZ_TRAZABILIDAD.md`).
- `T1.4` Definición del protocolo de línea base manual para comparación antes/después.

### Fase 2: Arquitectura, Modelo Relacional y Selección de IA (Semanas 5 – 8)
- `T2.1` Diseño de arquitectura en capas, estructura Laravel 12 y ADRs (`ARQUITECTURA.md`, `DECISIONES_TECNICAS.md`, diagramas Mermaid).
- `T2.2` Diseño del modelo entidad-relación y diccionario de datos (`MODELO_DATOS.md`, `DICCIONARIO_DATOS.md`, `diagrams/entidad_relacion.md`).
- `T2.3` Definición del sistema visual empresarial (azul oscuro, superficies claras, accesibilidad WCAG 2.1 AA, responsive).
- `T2.4` Comparación documentada de proveedores de IA (OpenAI GPT-4o-mini, Gemini 2.5 Flash, Claude 3.5 Haiku y SimulatedPropertyExtractor).

### Fase 3: Configuración del Proyecto Laravel 12, Base de Datos y Frontend (Semanas 8 – 10)
- `T3.1` Inicialización de Laravel 12 en `Danna/` sin alterar `F-DC-124.doc`.
- `T3.2` Configuración de MySQL 8.4, `.env`, `.env.example`, `.gitignore`.
- `T3.3` Configuración de Vite, Tailwind CSS, Alpine.js, Lucide Icons y Chart.js.
- `T3.4` Configuración de pruebas PHPUnit/Pest y Laravel Pint.

### Fase 4: Desarrollo Backend (Semanas 10 – 12)
- `T4.1` Migraciones, modelos Eloquent, relaciones, factories y seeders con datos sintéticos de Minneapolis.
- `T4.2` Autenticación, recuperación de contraseña, perfil, roles (`admin`/`analyst`) y Policies/Gates.
- `T4.3` Gestión CRUD de propiedades On Market con control de concurrencia optimista (`version`), conversión `sq ft <-> m²` y `DECIMAL(12,2)` en USD.
- `T4.4` Gestión CRUD de propiedades comparables, historial inmutable de estados y bitácora de auditoría (`AuditLoggerService`).
- `T4.5` Módulo de reportes/exportación CSV y Módulo 9 de evaluación académica.

### Fase 5: Desarrollo Frontend (Semanas 12 – 13)
- `T5.1` Layout maestro responsivo (sidebar lateral, barra superior, breadcrumbs, notificaciones, selector ES/EN).
- `T5.2` Vistas de autenticación, perfil y gestión de usuarios.
- `T5.3` Dashboard con KPIs reales y gráficos Chart.js.
- `T5.4` Vistas de propiedades On Market (listado con búsqueda/filtros/paginación, creación, edición, detalle con pestañas).
- `T5.5` Vistas de comparables (tabla comparativa lado a lado), historial de estados, reportes, auditoría y evaluación académica.

### Fase 6: Integración de Inteligencia Artificial (Semanas 13 – 15)
- `T6.1` Contrato `PropertyDescriptionExtractorInterface`, `ExtractedPropertyData` y `SchemaValidator`.
- `T6.2` Proveedores `OpenAiPropertyExtractor`, `GeminiPropertyExtractor` y `SimulatedPropertyExtractor` (explícitamente etiquetado).
- `T6.3` Endpoint protegido con rate limiting, manejo de timeouts/errores y degradación al registro manual.
- `T6.4` Interfaz de vista previa editable y confirmación humana obligatoria sin sobrescribir campos sin autorización.

### Fase 7: QA, Seguridad y Evaluación Comparativa (Semanas 15 – 19)
- `T7.1` Pruebas unitarias, de integración, autorización RBAC, formularios, concurrencia optimista y extracción IA.
- `T7.2` Recorrido E2E en navegador real con capturas de evidencia en `docs/evidence/`.
- `T7.3` Revisión de seguridad OWASP y cumplimiento Ley 1581 de 2012 (`INFORME_SEGURIDAD.md`).
- `T7.4` Ejecución del conjunto de referencia del Módulo 9 e informe de resultados (`INFORME_PRUEBAS.md`, `INFORME_EVALUACION_IA.md`).

### Fase 8: Preparación para Producción y Documentación Final (Semanas 19 – 22)
- `T8.1` Compilación optimizada de assets (`npm run build`), verificación de configuración de producción y procedimientos de backup/despliegue.
- `T8.2` Manuales (`MANUAL_USUARIO.md`, `MANUAL_TECNICO.md`, `MANUAL_INSTALACION.md`, `MANUAL_DESPLIEGUE.md`, `INTEGRACION_IA.md`).
- `T8.3` Informe final de desarrollo (`INFORME_FINAL_DESARROLLO.md`, `PROGRESO.md`) y `README.md`.

---

## 3. Dependencias Críticas y Ruta de Ejecución

```text
Fase 1 (Análisis y Requisitos)
  └──► Fase 2 (Arquitectura, Modelo ER y Contrato IA)
         └──► Fase 3 (Laravel 12, MySQL 8.4 y Frontend Base)
                └──► Fase 4 (Backend: Auth, Propiedades, Comparables, Auditoría, Evaluación)
                       ├──► Fase 5 (Frontend Blade + Tailwind + Alpine + Chart.js)
                       └──► Fase 6 (Módulo IA: OpenAI/Gemini + Simulado + Confirmación Humana)
                              └──► Fase 7 (QA Automatizado, Navegador, Seguridad y Evaluación IA)
                                     └──► Fase 8 (Producción, Manuales y Cierre Académico)
```

---

## 4. Criterios de Definición de Hecho (DoD)

1. Cumple criterios de aceptación funcionales y autorización RBAC.
2. Formato de código conforme a PSR-12 (`Laravel Pint`).
3. Pruebas automatizadas en verde.
4. Mutaciones críticas registradas en `audit_logs` / `property_status_histories` / `ai_extractions`.
5. Interfaz bilingüe ES/EN sin claves faltantes.
6. Cero credenciales o datos personales sensibles en el repositorio.
