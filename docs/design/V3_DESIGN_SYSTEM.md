# Ardila Property V3 — Sistema de diseño

Fecha: 2026-12-02. Dirección conservada: **Editorial Private Brokerage** en claro y **Obsidian Precision Terminal** en oscuro.

Este documento refina el sistema ya existente; no introduce un segundo conjunto de componentes. La fuente ejecutable de tokens es `resources/css/app.css`; los comportamientos compartidos están en `resources/js/app.js` y los componentes en `resources/views/components/ui/`.

Contenido: [identidad](#identidad-y-jerarquía), [tokens](#tokens-y-temas), [tipografía](#tipografía-y-cifras), [componentes](#componentes-y-estados), [movimiento y accesibilidad](#movimiento-responsive-y-accesibilidad) y [continuidad](#continuidad).

## Identidad y jerarquía

El producto es un espacio de trabajo para análisis inmobiliario. La identidad editorial se concentra en títulos y marca; formularios, tablas, acciones y cifras mantienen una tipografía operativa. Navy estructura la navegación; el dorado señala marca y énfasis; Emerald comunica confirmación o diferencias positivas sin prometer rentabilidad.

La métrica principal del dashboard es ARV de cartera activa, con explicación de su procedencia manual. Los indicadores secundarios distinguen inventario total, activos, cerrados, descartados, archivados y negociaciones. Los paneles ajustan su altura a su contenido. No se agregan series históricas, fotografías de inmuebles ni resultados académicos ficticios para completar espacio.

## Tokens y temas

| Token existente | Claro V3 | Oscuro V3 | Función |
|---|---|---|---|
| `--surface-canvas` | `#F7F6F2` | `#0D1117` | Lienzo Ivory / Obsidian |
| `--surface-card` | `#FFFFFF` | `#111B29` | Superficie de trabajo |
| `--surface-subtle` | `#FAF9F6` | `#0E1622` | Cabeceras, agrupación y contexto |
| `--text-primary` | `#101C2C` | `#F1F5F9` | Texto principal e importes |
| `--text-secondary` | `#475569` | `#CBD5E1` | Información auxiliar relevante |
| `--text-muted` | `#58687D` | `#94A3B8` | Metadatos; revisar contraste sobre cada superficie |
| `--accent-gold` | `#C5A572` | `#D4B483` | Marca; no usar como texto pequeño sobre blanco sin adaptación |
| `--accent-emerald` | `#127466` | `#2DD4BF` | Confirmaciones y semántica positiva; ajuste de contraste respecto a `#168575` |
| `--focus-ring` | `#876631` | `#D4B483` | Foco de teclado con contraste adaptado |
| `--accent-danger` | `#B91C1C` | `#F87171` | Error y acción sensible |

Los valores V3 de esta tabla se contrastaron con `resources/css/app.css` durante integración. El CSS y el render real prevalecen frente a una descripción desactualizada. Los controles nativos, gráficos, diálogos y estados deben adoptar el mismo tema. La preferencia se persiste antes del render inicial mediante la infraestructura existente; no se cambia por página.

## Tipografía y cifras

La fuente previa era Instrument Serif. La comparación conceptual incluyó Playfair Display y DM Serif Display; no se afirma una prueba de render de esas familias si no se cargaron. Se adopta **Georgia** como alternativa editorial de menor condensación y disponibilidad local, sin nueva dependencia ni descarga obligatoria. Se conserva Plus Jakarta Sans para operación, servida localmente por `@fonts` y el plugin Vite instalado, con fallback del sistema. La aplicación no solicita Google Fonts durante la navegación.

- Títulos de módulo: aproximadamente 36 px, peso 400, tracking moderado de `-0.025em` y ajuste responsive; la escala del login puede ser mayor por su composición.
- Títulos de sección: sans, 14–18 px y peso semibold; no se usa display en etiquetas pequeñas.
- Controles móviles: tamaño de texto mínimo de 16 px para evitar zoom automático de inputs en iOS.
- Importes, conteos, porcentajes y duraciones: `font-variant-numeric: tabular-nums`; columnas numéricas alineadas a la derecha.
- ARV, precio publicado y oferta se etiquetan por separado. La diferencia porcentual describe su fórmula y no se denomina ROI o beneficio.

## Componentes y estados

Se reutilizan `<x-ui.button>`, `<x-ui.badge>`, `<x-ui.card>`, `<x-ui.empty-state>` y `<x-ui.toast>`. La información relacionada se agrupa por proximidad y divisores; se evita duplicar contenedores para cada cifra. Radios de componentes y superficies siguen las clases existentes, con superficies principales de 12–16 px y pills reservadas para filtros o estados.

La iconografía mantiene Lucide con el conjunto de iconos efectivamente usados. La compilación comparada pasó de 747.09 a 271.62 KB de JavaScript sin comprimir (200.45 a 93.64 KB gzip). No se agregaron dependencias para esta reducción y no se equipara el tamaño del bundle a una mejora de rendimiento percibido ya medida.

Los formularios mantienen los mismos nombres y contratos backend. La navegación por secciones no desmonta ni limpia entradas. Los botones de guardado tienen un estado real de envío; los errores mantienen datos y señalan recuperación. Los diálogos necesitan nombre, cierre accesible, Escape y retorno de foco. La navegación móvil debe evitar controles fuera de pantalla alcanzables con Tab.

En Property Intelligence solo se gestionan área, unidad, dormitorios, baños, garaje y condición. Los valores ausentes se presentan como desconocidos, no como negativos. Se mantiene revisión humana y selección de campos antes de aplicar; una respuesta HTTP fallida nunca produce un estado de confirmación. Evidencia textual, si se presenta, debe existir literalmente o identificarse como interpretación.

## Movimiento, responsive y accesibilidad

Se conservan `--duration-fast: 140ms`, `--duration-base: 220ms`, `--duration-modal: 280ms`, `--ease-out` y `--ease-drawer` como base existente. Las interacciones operativas priorizan transform y opacity, con interrupción y carga real. `prefers-reduced-motion` debe afectar tanto CSS como Chart.js. No se añade una biblioteca de animación.

Los breakpoints siguen Tailwind existente. La matriz de revisión comprende 1920×1080, 1440×900, 1366×768, 1024×768, 768×1024, 390×844 y 360×800. Las safe areas y el espacio inferior evitan que la navegación fija tape controles. Los breadcrumbs móviles muestran contexto comprensible sin fragmentos truncados. Un resultado de emulación no sustituye prueba física de teclado virtual y safe areas en iOS/Android.

El objetivo es WCAG AA: texto normal 4.5:1, texto grande 3:1, foco visible, labels asociados, objetivos táctiles adecuados, alternativas textuales para gráficos y recorrido de teclado coherente. Esta especificación no afirma conformidad completa: las comprobaciones ejecutadas y pendientes se documentan en [V3_TEST_REPORT.md](../testing/V3_TEST_REPORT.md).

## Continuidad

No cambiar nombres de tokens o introducir valores paralelos sin revisar componentes consumidores. No traducir los valores internos de estados, direcciones o descripciones originales; traducir su representación visual mediante los archivos ES/EN. Conservar el contrato Gemini y sus seis atributos, roles, Policies, auditoría, concurrencia y controles de revisión humana. Consultar [V3_AUDIT.md](V3_AUDIT.md), el [reporte de rediseño](V3_REDESIGN_REPORT.md) y [HANDOFF.md](../HANDOFF.md) para el estado comprobado de implementación.
