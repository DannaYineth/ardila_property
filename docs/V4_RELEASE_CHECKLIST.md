# V4 — criterios de salida

Actualizado: 2026-12-04. Rama local `feature/product-experience-v4`. Restauración V3: `ffddef1`.

## Verificado localmente

- [x] Continuidad V3, cambios ajenos conservados y rama V4 creada sin push.
- [x] Stack y dependencias preservados; migración aditiva de fotografías aplicada previamente (12 migraciones en total), sin cambios de proveedor IA.
- [x] Identidad SVG original integrada como propuesta pendiente de validación corporativa.
- [x] Login, navegación, cartera, comparables, reportes, evaluación, usuarios, auditoría y perfil revisados.
- [x] Integridad financiera, seis atributos IA, revisión humana, permisos, concurrencia y CSV conservados en pruebas.
- [x] Confirmaciones IA lentas conservan cambios intervenidos; sesión académica cerrada rechaza mediciones en servidor.
- [x] Build, Pint, Blade, plataforma y suite automatizada aprobados; [resultados](testing/V4_TEST_REPORT.md).
- [x] Ocho tamaños, dos roles, dos temas y muestras EN verificados; evidencias V4 separadas.
- [x] Secretos/documento académico/BD excluidos; búsqueda de patrones de claves sin coincidencias en código y documentación inspeccionados.
- [x] Informes de diseño, pruebas, accesibilidad, rendimiento y continuidad actualizados.
- [x] Tarjetas con portada propia prioritaria o referencia fotográfica etiquetada; galería con error recuperable y reintento comprobado.
- [x] Bloqueo automático de pruebas fuera de `ardila_property_test`, incluyendo overrides por URL y conexión de escritura.
- [x] Cierre funcional: 74 pruebas / 2.113 aserciones; auditorías Composer y npm sin vulnerabilidades conocidas en la consulta del 2026-12-04.
- [x] Cierre de navegador: 490 registros responsive, 15 interacciones, 40 comprobaciones fotográficas de solo lectura y 55 registros focalizados de accesibilidad; observaciones humanas conservadas.

La entrega queda cerrada para revisión y demostración local. Las nuevas evidencias se guardan en `docs/evidence/v4/finalization-2026-12-04`; no sustituyen las anteriores. La aceptación empresarial y la habilitación de producción requieren las verificaciones que siguen.

## Demostración académica

**Preparación técnica local verificada.** Utilizar datos sintéticos identificados, explicar ARV manual, real/simulado y confirmación frente a exactitud. La evaluación OE4 real debe ejecutarla el evaluador con referencias verificadas y un protocolo común. No se sustituyen esas mediciones por resultados de tests. Comprobar el entorno local y el acceso previsto a Gemini antes de una demostración externa; una llamada real requerirá controlar su gasto.

## Validación operativa

**Pendiente de aceptación empresarial.** Revisar con analistas el flujo completo, definición de estados, identidad propuesta, corrección de evidencias y tiempos con volumen representativo. Verificar lector de pantalla, zoom real y dispositivos físicos. La lista de evaluación usa las mediciones de toda la sesión: el evaluador debe comparar conjuntos equivalentes de casos.

## Producción

**No declarada lista.** Pendientes: infraestructura y configuración final, TLS, SMTP/recuperación real, secretos y rotación, backups con restauración, observabilidad, sesiones y permisos operativos, auditoría actualizada de dependencias, carga, validación de accesibilidad y aceptación corporativa. El entorno PHP local muestra extensiones duplicadas que deben revisarse antes de preparar otro entorno.

No hay autorización de despliegue, contratación, publicación, push ni migración destructiva. Kanban, búsqueda global, notificaciones y exportación académica adicional son opciones complementarias; la vista de tarjetas ya está implementada.
