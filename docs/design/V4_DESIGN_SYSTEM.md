# Ardila Property V4 — sistema de diseño

Fecha: 2026-12-03. Evolución del [sistema V3](V3_DESIGN_SYSTEM.md); su paleta, tipografía y componentes siguen vigentes. La fuente ejecutable continúa en `resources/css/app.css`, `resources/js/app.js` y `resources/views/components/ui/`.

## Identidad y recursos

**Ardila Property — Real Estate Intelligence** conserva Editorial Private Brokerage en claro y Obsidian Precision Terminal en oscuro. La A se construye con dos apoyos inclinados, travesaño y línea de base: geometría arquitectónica legible a tamaño pequeño. Es una propuesta original integrada al producto, pendiente de validación por Ardila Property; no un manual corporativo aprobado.

| Recurso en `public/brand/` | Uso |
|---|---|
| `logo-light.svg` / `logo-dark.svg` | Firma horizontal para fondos claros / oscuros. |
| `monogram-light.svg` / `monogram-dark.svg` | Monograma compacto para acceso, sidebar, navegación móvil y errores. |
| `isotype.svg` | Símbolo independiente, sin firma textual. |
| `favicon.svg` | Identificación del navegador. |

Los SVG usan geometría vectorial sin fotografías ni recursos de terceros. Las firmas horizontales incluyen texto con familias de respaldo; su apariencia puede variar si se distribuyen fuera de la aplicación. Los recursos autónomos tienen título accesible. Cuando la marca acompaña texto equivalente en la interfaz, la imagen es decorativa para evitar lectura duplicada.

`<x-ui.brand />` combina monograma y nombre con descriptor. `inverse` adopta la versión para fondos oscuros y `compact` omite la firma. Sus imágenes declaran dimensiones para reservar espacio. El enlace o control que contiene una marca compacta debe mantener nombre accesible propio.

## Fotografía, ilustración y estados vacíos

Las imágenes principales son recursos WebP locales con origen y licencia registrados en [ASSET_REGISTRY](ASSET_REGISTRY.md). El login ofrece dos fotografías arquitectónicas; el dashboard usa Minneapolis diurno en claro y nocturno en oscuro, con atribución visible. Las fotografías de vivienda son ejemplos de Pexels dentro de una galería demostrativa explícita: no se asignan al inventario real.

La ficha y las tarjetas prefieren la portada real autorizada mediante almacenamiento privado. Cuando no existe fotografía, la ficha mantiene el SVG original «property-placeholder»; las tarjetas utilizan una referencia exterior de la biblioteca local, con etiqueta «Imagen ilustrativa» y aclaración de que no corresponde al inmueble. La referencia no se guarda en la ficha. Los estados sin cartera o sin resultados comparten las ilustraciones SVG de la familia. La carga admite WebP, JPEG y PNG en el navegador, y transforma a WebP optimizado antes de la solicitud; el servicio privado exige procedencia y confirmación de derechos. La galería muestra un mensaje recuperable si falla la imagen y permite reintentar su carga.

## Continuidad de tokens y componentes

Se conservan Navy `#101C2C`, champagne `#C5A572` / `#D4B483`, superficies Ivory y Obsidian, Georgia editorial y Plus Jakarta Sans operativa local mediante `@fonts`. Los textos secundarios y controles siguen los tokens de contraste V3; el dorado no sustituye etiquetas ni estados semánticos.

Las acciones reutilizan `<x-ui.button>`: primaria para completar la tarea, secundaria para apoyo, `ghost` para acciones terciarias/contextuales, `danger` para operaciones destructivas y enlaces para navegación. `emerald` identifica confirmación cuando corresponde. Se conservan alturas, radio, foco, disabled y `ui-press`; una acción en espera representa una solicitud real.

El alta de usuarios utiliza `dialog.ui-drawer`: lateral derecho, ancho máximo 34 rem, altura `100dvh`, desplazamiento interno y safe area. En móvil ocupa el ancho disponible. Se conserva la semántica y el foco del diálogo nativo; no se reemplaza por un contenedor visual sin protección de foco.

El menú de perfil usa `details`/`summary` y permite cierre con Escape o fuera del menú. Sidebar y navegación móvil exponen sección activa mediante `aria-current`; los enlaces colapsados muestran etiqueta tanto en hover como en foco. Los permisos proceden de las comprobaciones de servidor existentes.

Los errores 403/404/419/500 comparten layout y marca, con explicación y ruta de recuperación. No se promete recuperación de cambios no enviados. Los filtros de reportes describen su alcance global antes de mostrar indicadores; las tablas extensas admiten desplazamiento local por teclado sin desplazar todo el documento.

## Movimiento, responsive y estados

- La entrada de autenticación dura el token base V3, 220 ms, con desplazamiento de 6 px y opacidad. Solo se activa bajo `prefers-reduced-motion: no-preference`.
- Sidebar, diálogos, botones y gráficos conservan el movimiento operativo existente. No se añadieron stagger decorativo, porcentajes de extracción ficticios ni librerías.
- Los campos y destinos de foco usan margen de desplazamiento para separarse del encabezado fijo. Los datos siguen usando cifras tabulares; las superficies de comparables conservan dos decimales.
- El workbench diferencia procesar, revisar, confirmar, cerrar vista previa y guardar propiedad. Cerrar una vista previa no equivale a descartar una extracción persistida.
- Si cambian la descripción o los campos mientras responde la confirmación IA, prevalece la edición local y se explica el resultado del servidor. No se muestra un éxito de aplicación que no ocurrió.
- Los estados vacíos de evaluación indican cómo generar mediciones; los de auditoría distinguen filtros sin coincidencias. Los datos desconocidos no se transforman en ceros o negaciones.

La matriz responsive y los límites de accesibilidad se documentan en los [informes V4](../testing/V4_TEST_REPORT.md). La emulación de móvil no certifica teclado virtual, lectores de pantalla ni hardware físico.

## Aplicación y continuidad

La identidad es compartida por login, recuperación, restablecimiento, shell y errores. El dashboard y los demás módulos conservan la jerarquía editorial V3; no se introduce un segundo sistema de tokens ni otra capa frontend.

Ver [V4_PRODUCT_EXPERIENCE](V4_PRODUCT_EXPERIENCE.md) para los cambios por archivo, decisiones y skills consultadas; [HANDOFF](../HANDOFF.md) concentra cómo continuar. Nuevas vistas deben reutilizar estos componentes, conservar datos reales y respetar los contratos financieros, académicos y de confirmación humana.
