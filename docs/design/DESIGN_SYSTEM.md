# Ardila Property Design System — Editorial Private Brokerage + Obsidian

**Rama:** `feature/premium-ui-redesign`  
**Fuente de verdad CSS:** `resources/css/app.css`  
**Fuente de verdad JS/Temas:** `resources/js/app.js`

---

## 1. Tokens de Color (Modo Claro Editorial + Modo Oscuro Obsidian)

| Token CSS | Modo Claro (Concepto A) | Modo Oscuro (Concepto B) | Uso |
|---|---|---|---|
| `--surface-canvas` | `#F5F5F0` (Ivory) | `#0B111A` (Obsidian) | Fondo general del espacio de trabajo |
| `--surface-card` | `#FFFFFF` | `#111B29` (Midnight Slate) | Superficies principales y tablas |
| `--surface-subtle` | `#FAF9F6` | `#0E1622` | Barras de filtros, encabezados de tabla, paneles secundarios |
| `--border-hairline` | `#E5E3DC` | `rgba(255,255,255,0.08)` | Divisores estructurales `1px` |
| `--text-primary` | `#101C2C` (Midnight Navy) | `#F1F5F9` | Encabezados, direcciones, cifras financieras |
| `--text-muted` | `#64748B` (Slate) | `#94A3B8` | Etiquetas secundarias y metadatos |
| `--accent-gold` | `#C5A572` (Champagne Gold) | `#D4B483` | Acentos de marca, foco de teclado, estados en negociación |
| `--accent-emerald` | `#168575` (Emerald) | `#2DD4BF` | ARV, márgenes positivos, confirmaciones IA, cierres |

## 2. Sistema Tipográfico
- **Display editorial:** `Instrument Serif` (títulos `h1` de pantalla y monograma `A`).
- **UI y datos financieros:** `Plus Jakarta Sans` con `font-variant-numeric: tabular-nums` en todas las cifras USD, áreas y conteos, `text-wrap: balance` en encabezados y `text-wrap: pretty` en párrafos.

## 3. Tokens de Movimiento y Accesibilidad
- `--ease-out: cubic-bezier(0.23, 1, 0.32, 1)` (`140ms`–`220ms`)
- `--ease-drawer: cubic-bezier(0.32, 0.72, 0, 1)` para drawer móvil
- Feedback táctil `.ui-press:active { transform: scale(0.96) }`
- Respeto estricto a `@media (prefers-reduced-motion: reduce)`
- Enlace *Skip to main content* + `:focus-visible` en Champagne Gold (`2px`) + áreas táctiles `>= 40px`

## 4. Componentes Blade Reutilizables (`resources/views/components/ui/`)
- `<x-ui.button>` (`primary`, `secondary`, `emerald`, `danger`, `ghost`; tamaños `sm`, `md`, `lg`)
- `<x-ui.badge>` (`neutral`, `navy`, `gold`, `emerald`, `danger` con punto indicador sutil)
- `<x-ui.card>` (superficie hairline adaptable a claro/oscuro)
- `<x-ui.empty-state>` (estado vacío editorial con ícono, título y CTA)
- `<x-ui.toast>` (notificaciones con entrada/salida suave y cierre manual/automático)
