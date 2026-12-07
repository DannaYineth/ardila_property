# Diagnóstico Visual y Auditoría UX/UI — Ardila Property

**Fecha:** Diciembre 2026  
**Rama:** `feature/premium-ui-redesign`  
**Evidencias inspeccionadas:** Capturas reales en `docs/evidence/` (`01_login.png` a `10_mobile_dashboard.png`) y vistas Blade en `resources/views/`.  
**Skills aplicadas en el diagnóstico:** `frontend-design`, `impeccable`, `emil-design-eng`, `make-interfaces-feel-better`.

---

## 1. Resumen Ejecutivo

La plataforma actual de **Ardila Property** es funcionalmente sólida (9 módulos, MySQL 8.4, 20 pruebas en verde y Google Gemini `gemini-3.5-flash-lite` verificado en vivo), pero su capa visual presenta los rasgos clásicos de una **plantilla administrativa genérica**: exceso de tarjetas idénticas con bordes uniformes, falta de jerarquía tipográfica, gráficos con colores arbitrarios de arcoíris, fugas de jerga técnica hacia el analista inmobiliario y un flujo de extracción IA enterrado verticalmente dentro de un formulario extenso.

---

## 2. Hallazgos Críticos por Pantalla y Principio

| Severidad | Pantalla / Archivo | Situación Actual (Antes) | Problema Detectado | Dirección de Corrección (Después) |
|---|---|---|---|---|
| **ALTA** | **Login** (`01_login.png`, `auth/login.blade.php`) | Tarjeta blanca centrada sobre fondo gris plano `#F1F5F9` con ícono genérico arriba. | Sin identidad inmobiliaria ni presencia de marca; idéntica a cualquier starter kit genérico. | Composición asimétrica con narrativa visual de *Premium Real Estate Intelligence* (Minneapolis), tipografía editorial y jerarquía clara. |
| **ALTA** | **Dashboard** (`02_dashboard.png`, `dashboard/index.blade.php`) | 5 tarjetas KPI idénticas (`grid-cols-5`) con el mismo peso visual + gráfico de barras con 7 colores saturados distintos (gris, azul, morado, ámbar, naranja, rojo, verde). | *Card soup* sin foco jerárquico; gráfico con apariencia infantil/Bootstrap que resta credibilidad financiera. | Métrica principal destacada + franja de KPIs secundarios sin cajas redundantes; gráficos monocromáticos/armónicos en Midnight Navy, Champagne Gold y Emerald. |
| **ALTA** | **Extracción IA Gemini** (`04_ai_extraction_preview.png`, `properties/_form.blade.php`) | Sección #3 vertical dentro de un formulario de 4 tarjetas; botón morado `bg-indigo-600` y caja `bg-indigo-50/70`. | Gradiente/morado cliché de plantillas IA; el analista debe hacer scroll arriba/abajo para comparar la descripción original con los 6 campos extraídos y los campos actuales del formulario. | **Workbench interactivo en dos columnas** (Descripción original vs. Extracción estructurada Gemini) con campos editables, estados explícitos para `null`, protección visual de sobrescritura y cero clichés morados. |
| **ALTA** | **Fuga de jerga técnica** (`02_dashboard.png`, `03_properties_list.png`, `05_property_detail_comparables.png`) | Badge `IA: GEMINI` fijo en header de todas las pantallas; `· v1` visible en cada dirección del listado; log crudo (`auth.login`, `ai.confirmed`, `Property #5`, `AiExtraction #6`). | Expone detalles de infraestructura (concurrencia optimista, slugs internos, nombres de modelos Eloquent) al analista inmobiliario. | Ocultar `v1` del listado (mostrar solo en conflicto o metadatos técnicos); traducir actividad a lenguaje natural de negocio; mostrar estado de Gemini contextualmente en el módulo IA. |
| **MEDIA** | **Listado de Propiedades** (`03_properties_list.png`, `properties/index.blade.php`) | Tarjeta de filtros pesada sobre tarjeta de tabla; badges sólidos hiper-saturados; enlaces `Ver Editar` sin jerarquía ni área táctil. | Doble borde innecesario, baja escaneabilidad de márgenes financieros (Oferta vs. ARV) y acciones poco refinadas. | Barra de filtros integrada + pestañas rápidas por estado; indicadores de estado sutiles (punto de color + tinte suave); columna explícita de margen/spread ARV y acciones claras con área táctil >= 40px. |
| **MEDIA** | **Detalle y Comparables** (`05_property_detail_comparables.png`, `properties/show.blade.php`) | 5 tarjetas financieras idénticas + 5 sub-cajas grises para características físicas + tabla comparativa básica. | Fragmentación excesiva en cajas pequeñas; alto ruido visual de bordes. | Franja financiera unificada con divisores hairline, ficha de especificaciones limpia y tabla comparativa con resaltado sutil de deltas. |
| **MEDIA** | **Experiencia Móvil** (`10_mobile_dashboard.png`) | Apilamiento vertical de 5 tarjetas KPI gigantes que ocupan más de una pantalla completa antes de mostrar cualquier propiedad. | Versión comprimida de escritorio, no experiencia móvil nativa. | Grid compacto 2×2 para KPIs en móvil, navegación optimizada, tablas adaptadas a tarjetas escaneables y áreas táctiles de 44×44px. |
| **MEDIA** | **Microinteracciones y Movimiento** (Global) | Uso genérico de `transition` sin curvas personalizadas, sin `:active` tactile press (`scale(0.96)`), sin estados skeleton ni `prefers-reduced-motion`. | Sensación estática y poco refinada al interactuar con botones, modales, pestañas y extracción de Gemini. | Aplicar curvas `cubic-bezier(0.23, 1, 0.32, 1)` (< 250ms), feedback táctil `scale(0.96)`, transiciones solo en `transform`/`opacity` y soporte estricto de `prefers-reduced-motion`. |
| **MEDIA** | **Tipografía** (`resources/css/app.css`) | Fuente del sistema por defecto sin escala expresiva ni diferenciación entre encabezados, cuerpo y cifras financieras. | Falta de personalidad de marca y contraste jerárquico. | Adoptar sistema tipográfico dedicado (`Plus Jakarta Sans` / `Manrope` / `Inter` + display opcional) con `text-wrap: balance`, `tabular-nums` y tracking calibrado. |

---

## 3. Reglas de Diseño Adoptadas para las 3 Propuestas

1. **Eliminar el *card soup*:** Usar superficies con elevación sutil o divisores hairline (`1px`) en lugar de encerrar cada grupo en una caja con borde grueso.
2. **Eliminar clichés de IA:** Cero botones morados/índigo, cero destellos decorativos, cero porcentajes de confianza inventados.
3. **Paleta sectorial inmobiliaria:** Partir de Midnight Navy (`#101C2C`), Champagne Gold (`#C5A572`), Ivory (`#F5F5F0`), White (`#FFFFFF`), Slate (`#64748B`) y Emerald (`#168575`), ajustando contraste WCAG AA (>= 4.5:1 en texto normal).
4. **Eficiencia operativa primero:** Cada propuesta debe mejorar la velocidad de lectura financiera y comparación de propiedades, nunca sacrificar usabilidad por ornamento.
