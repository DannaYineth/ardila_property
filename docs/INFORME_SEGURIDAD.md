# Informe de Seguridad Informática y Protección de Datos

**Proyecto:** Sistema web Ardila Property (Propuesta UTS `65-2026-273`)

## 1. Controles de Seguridad Implementados y Verificados
| Control | Implementación en el Sistema | Estado |
|---|---|---|
| **Protección CSRF** | Middleware `VerifyCsrfToken` de Laravel en todas las rutas mutadoras + cabecera `X-CSRF-TOKEN` en `fetch` de IA. | Verificado |
| **Prevención XSS** | Escape automático en todas las plantillas Blade (`{{ }}`), sin renderizado `{!! !!}` de texto no confiable. | Verificado |
| **Prevención SQL Injection** | Eloquent ORM y consultas parametrizadas PDO en todas las búsquedas y filtros. | Verificado |
| **Autorización RBAC** | `PropertyPolicy`, `UserPolicy` y Gates (`manage-users`, `view-audit-logs`); analistas reciben HTTP 403 en `/users` y `/audit-logs`. | Verificado (PHPUnit) |
| **Asignación Masiva** | `$fillable` explícito en los 10 modelos Eloquent y validación estricta en `FormRequest`. | Verificado |
| **Hashing de Contraseñas** | `bcrypt` (12 rondas en producción), nunca almacenadas en texto plano. | Verificado |
| **Rate Limiting** | Límite de 5 intentos/minuto en login (`RateLimiter`) y `throttle:20,1` en `POST /ai/extract`. | Verificado |
| **Concurrencia Optimista** | Columna `version` en `properties` verificada atómicamente para impedir sobrescrituras silenciosas. | Verificado (PHPUnit) |
| **Gestión de Secretos** | `.env` excluido en `.gitignore`; API Keys leídas exclusivamente en backend vía `config/ai.php`. | Verificado |
| **Prevención Prompt Injection** | Descripciones inmobiliarias delimitadas como datos no confiables + `SchemaValidator` que filtra campos no autorizados. | Verificado (PHPUnit) |
| **Cumplimiento Ley 1581 de 2012** | `F-DC-124.doc` excluido de Git (`.gitignore`), cero datos personales reales del documento en seeders, pruebas o vistas. | Verificado |

## 2. Recomendaciones Previas a Producción
1. Establecer `APP_DEBUG=false`, `APP_ENV=production` y `SESSION_SECURE_COOKIE=true` bajo HTTPS/TLS 1.3.
2. Reemplazar o desactivar las cuentas de demostración (`*.test`) antes de abrir acceso en producción.
3. Configurar proveedor real de IA (`AI_PROVIDER=openai` o `gemini`) con API Key dedicada y límites de gasto en la consola del proveedor.
