# Manual de Usuario — Sistema Web Ardila Property

**Proyecto:** Sistema web con Inteligencia Artificial para la extracción y organización de información en el análisis de propiedades inmobiliarias de Minneapolis 2026  
**Propuesta UTS:** `65-2026-273`

La interfaz V4 utiliza la firma **Ardila Property — Real Estate Intelligence** y un monograma A original. Es una propuesta de identidad del producto pendiente de validación empresarial. En escritorio, el menú de perfil superior reúne **Mi Perfil**, **Apariencia** y **Cerrar sesión**; en móvil, la barra inferior conserva los accesos principales y el menú lateral ofrece las opciones permitidas para su rol. La apariencia se conserva en el navegador.

---

## 1. Acceso al Sistema
1. Ingrese a la URL del sistema (en local: `http://127.0.0.1:8000/login`).
2. Introduzca su correo electrónico y contraseña corporativos.
3. Si olvidó su contraseña, utilice el enlace **¿Olvidaste tu contraseña?** para solicitar un restablecimiento.
4. En la barra superior derecha puede alternar el idioma entre **ES** (Español) y **EN** (Inglés).

## 2. Panel de Control (Dashboard)
Muestra en tiempo real datos obtenidos directamente de MySQL:
- **KPIs:** Total de propiedades On Market, propiedades analizadas, en negociación, comparables vinculadas y extracciones IA.
- **Gráficos:** Distribución de propiedades por estado de negociación y resumen de extracciones IA.
- **Tablas rápidas:** Registros recientes y actividad reciente del sistema.

## 3. Gestión de Propiedades On Market
- **Consultar y filtrar:** En **Propiedades On Market** puede buscar por dirección, ciudad o código postal (ZIP), filtrar por estado, rango de precios en USD, dormitorios mínimos y rango de fechas, además de ordenar y paginar resultados.
- **Registrar nueva propiedad:** Haga clic en **+ Nueva Propiedad**, complete ubicación, valores financieros en USD (precio publicado, oferta, ARV, impuestos/taxes, deuda) y características físicas.
- **Editar propiedad (Concurrencia optimista):** Al guardar cambios, el sistema valida la versión del registro (`v1`, `v2`, ...). Si otro analista modificó la misma propiedad simultáneamente, el sistema le advertirá para evitar sobrescrituras accidentales.
- **Archivar:** Desde la ficha de detalle, el botón **Archivar** aplica eliminación lógica conservando historial y auditoría.

### Fotografías y vista de tarjetas

Puede alternar **Tabla** y **Tarjetas** sin perder los filtros y el orden. Las tarjetas muestran la portada cargada del inmueble. Si falta, aparece una fotografía de referencia con la etiqueta **Imagen ilustrativa** y la aclaración de que no corresponde a esa propiedad.

En la ficha, abra **Gestionar fotografías** para cargar imágenes propias o autorizadas, indicar procedencia y texto alternativo y confirmar los derechos. Se admiten hasta 12 fotografías; el navegador prepara JPEG, PNG o WebP como WebP antes de enviarlas. Puede seleccionar portada, ordenar y eliminar imágenes. Las fotografías se sirven con control de acceso.

La **galería de demostración** contiene referencias separadas de la ficha. Si una foto no carga, pulse **Reintentar carga** o seleccione otra; la ampliación queda deshabilitada hasta que la imagen esté disponible.

## 4. Extracción Asistida por Inteligencia Artificial
1. En el formulario de creación o edición, pegue la descripción textual del anuncio (en inglés o español) en la sección **3. Descripción Original y Extracción Asistida por IA**.
2. Pulse **Extraer características con IA**.
3. Revise la **Vista previa para revisión humana**:
   - Verifique el indicador de modo (**Proveedor Real** o **MODO SIMULADO** en desarrollo).
   - Los datos ausentes en el texto aparecen vacíos (`null`).
   - Edite cualquier campo si es necesario y marque únicamente las casillas que desea aplicar al formulario.
4. Pulse **Confirmar y aplicar seleccionados al formulario** y luego guarde la propiedad.
> **Nota:** La IA nunca calcula precios, ARV ni recomendaciones de compra; el criterio comercial pertenece siempre al analista.

## 5. Propiedades Comparables
En la ficha de cada propiedad (`/properties/{id}`):
- Pulse **+ Agregar Comparable** para registrar una propiedad comparable (dirección, precio de venta USD, área, dormitorios, baños, distancia, fecha de venta, enlace fuente).
- La **Tabla Comparativa** muestra lado a lado la propiedad principal frente a sus comparables, con la diferencia de precio en USD y el promedio de los comparables.
- Puede editar o desvincular controladamente cualquier comparable.

## 6. Seguimiento de Negociaciones
En la columna derecha de la ficha de propiedad, seleccione el nuevo estado de negociación, agregue una observación opcional y pulse **Actualizar estado**. Cada cambio queda registrado en la línea de tiempo inmutable con usuario y fecha.

## 7. Reportes y Exportación CSV
En **Reportes** puede consultar resúmenes filtrables de propiedades y extracciones IA, y descargar archivos **CSV compatibles con Microsoft Excel** (UTF-8 BOM).

## 8. Evaluación Académica (Módulo 9)
En **Evaluación Académica** puede crear sesiones de evaluación comparativa, registrar mediciones reales del método **Manual** y del método **Asistido por IA**, y visualizar el cálculo automático de exactitud ($E_{IA}$), reducción de tiempo ($R_T$) y reducción de errores ($R_E$).

## 9. Administración y Auditoría (Solo Administrador)
- **Usuarios:** Crear cuentas, asignar rol (`Administrador` o `Analista Inmobiliario`) y activar/desactivar acceso.
- **Auditoría:** Consultar y filtrar la bitácora inmutable de acciones del sistema.
