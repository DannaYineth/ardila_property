# Evaluación Comparativa de Propuestas Visuales — Ardila Property

**Objetivo:** Seleccionar una dirección visual distintiva de *Premium Real Estate Intelligence* antes de construir el Design System completo y migrar las 19 vistas operativas.  
**Capturas reales generadas:** 12 pantallas (`1440x900`) en `docs/design/proposals/{concept-a,concept-b,concept-c}/`.

---

## 1. Resumen de las Tres Direcciones

| Dimensión | Concepto A: Editorial Private Brokerage | Concepto B: Obsidian Precision Terminal | Concepto C: Architectural Modernist |
|---|---|---|---|
| **Referencia conceptual** | Private Wealth / Boutique Real Estate × Stripe | Linear × Apple Pro Financial Terminal | Ramp × Stripe Crisp Gallery |
| **Paleta principal** | Ivory `#F5F5F0` + Midnight Navy `#101C2C` + Champagne `#C5A572` + Emerald `#168575` | Obsidian `#0B111A` + Slate `#111B29` + Champagne `#D4B483` + Emerald `#168575` | Alabaster `#FAF9F6` + Deep Ink `#0F172A` + Muted Champagne `#B8965E` + Emerald `#0F766E` |
| **Tipografía** | `Instrument Serif` (títulos) + `Plus Jakarta Sans` (UI y cifras) | `Inter` (precisión tabular compacta) | `Manrope` (geométrica moderna) |
| **Navegación** | Sidebar editorial Midnight Navy (`256px`) | Rail compacto dark (`224px`) + barra `⌘K` | **Top-Nav horizontal** (libera `256px` de ancho para tablas financieras) |
| **Gemini Studio** | Mesa editorial dividida con texto fuente resaltado y hoja de verificación | Workbench oscuro de alta densidad con matriz de diferencias | Hoja comparativa minimalista de dos mitades con protección explícita de sobrescritura |

---

## 2. Evaluación según los 7 Criterios Obligatorios (Escala 1–10)

| Criterio | Concepto A (Editorial Brokerage) | Concepto B (Obsidian Terminal) | Concepto C (Architectural Modernist) |
|---|:---:|:---:|:---:|
| **1. Identidad visual** | **9.5** — Distintiva, cálida y autoritativa; combina Midnight Navy + Ivory + Champagne con personalidad propia. | **9.0** — Muy sofisticada y tecnológica; estética institucional de terminal. | **8.8** — Ultra limpia, contemporánea y refinada. |
| **2. Originalidad** | **9.5** — Rompe completamente el molde de plantilla admin gracias al contraste editorial + franja de capital Midnight Navy. | **9.0** — Diferenciador fuerte en el sector inmobiliario tradicional. | **8.5** — Sobria y moderna; destaca por la navegación superior y KPIs abiertos sin tarjetas. |
| **3. Jerarquía visual** | **9.5** — Foco inmediato en el volumen ARV y margen promedio sin *card soup*. | **9.2** — Excelente densidad de señal y embudo horizontal compacto. | **9.2** — Excelente equilibrio asimétrico (8/4 cols) con lectura instantánea. |
| **4. Usabilidad operativa** | **9.3** — Ideal para jornadas largas en oficina diurna, lectura rápida de tablas y revisión humana de Gemini. | **8.7** — Excelente para usuarios avanzados, aunque modo oscuro exclusivo puede cansar en oficinas muy iluminadas (requiere modo claro paritario). | **9.4** — Máximo espacio horizontal para tablas con múltiples columnas USD/m²/comparables. |
| **5. Accesibilidad (WCAG AA)** | **9.5** — Alto contraste natural sobre Ivory/Blanco y Midnight Navy (`> 10:1` en texto principal). | **9.0** — Buen contraste en oscuro; exige cuidado fino en grises secundarios `#64748B`. | **9.5** — Contraste sobresaliente sobre Alabaster/Blanco. |
| **6. Viabilidad técnica (Blade/Tailwind/Alpine)** | **9.5** — 100 % nativa en Tailwind v4 + Blade + Alpine.js, con soporte natural para modo oscuro derivado del Concepto B. | **9.5** — 100 % nativa; fácil de mantener como tema oscuro oficial. | **9.5** — 100 % nativa; requiere menú móvil bien resuelto para Top-Nav. |
| **7. Coherencia inmobiliaria (Ardila Property)** | **9.8** — Transmite exactamente patrimonio, precisión financiera y confianza en bienes raíces de Minneapolis. | **8.8** — Más orientada a fintech/trading que a corretaje inmobiliario clásico. | **9.2** — Muy coherente con software proptech moderno. |
| **PROMEDIO** | **9.51 / 10 (Recomendada como tema claro principal)** | **9.03 / 10 (Recomendada como tema oscuro paritario)** | **9.16 / 10** |

---

## 3. Recomendación del Equipo de Diseño

- **Opción recomendada (Híbrida A + B para tema claro/oscuro):** Adoptar **Concepto A (Editorial Private Brokerage)** como identidad principal en **modo claro** (Ivory `#F5F5F0` + Midnight Navy `#101C2C` + Champagne Gold `#C5A572` + Emerald `#168575`, `Instrument Serif` + `Plus Jakarta Sans`), tomando la **paleta Obsidian (`#0B111A` / `#111B29` / `#D4B483`) del Concepto B** como su **tema oscuro oficial**, y manteniendo la **limpieza de filtros por pestañas** en listados.
- **Alternativas igualmente listas para implementar:** Elegir **Concepto A puro**, **Concepto B (Dark-first)** o **Concepto C (Top-Nav Architectural Modernist)**.

---

## 4. Rutas de Vista Previa Local (Solo Desarrollo)

Con el servidor activo en `http://127.0.0.1:8000`, puedes abrir e inspeccionar cada pantalla directamente en tu navegador:
- **Concepto A:** `/design-proposals/concept-a/login` · `/dashboard` · `/properties` · `/gemini`
- **Concepto B:** `/design-proposals/concept-b/login` · `/dashboard` · `/properties` · `/gemini`
- **Concepto C:** `/design-proposals/concept-c/login` · `/dashboard` · `/properties` · `/gemini`
