# Documentación de Integración de Inteligencia Artificial

**Módulo 5 — Propuesta UTS `65-2026-273`**

## 1. Alcance Estricto
La IA se emplea **exclusivamente** para extraer y estructurar 6 atributos desde descripciones inmobiliarias en inglés o español:
1. `area_value` (valor numérico)
2. `area_unit` (`sqft` o `sqm`, con conversión automática a `area_sqm`)
3. `bedrooms` (entero)
4. `bathrooms` (decimal, soporta medios baños ej. `2.5`)
5. `garage` (texto descriptivo breve)
6. `property_condition` (condición general de la vivienda)

**Prohibiciones implementadas en código (`SchemaValidator.php` y prompts):**
- No realiza valoraciones ni calcula ARV/precios.
- No emite recomendaciones de inversión ni decisiones de compra.
- No inventa valores ausentes (`null` explícito).
- Nunca sobrescribe campos existentes sin confirmación humana explícita.

## 2. Contrato Intercambiable (`PropertyDescriptionExtractorInterface`)
El controlador `PropertyAiExtractionController` y el orquestador `PropertyExtractionOrchestrator` dependen exclusivamente de la interfaz `App\Contracts\AI\PropertyDescriptionExtractorInterface`, resuelta por `AiServiceProvider` según `AI_PROVIDER` en `.env`:
- `openai`: `OpenAiPropertyExtractor` (`gpt-4o-mini`, `response_format: json_object`, `temperature: 0`).
- `gemini`: `GeminiPropertyExtractor` (`gemini-3.5-flash-lite`, `responseMimeType: application/json`, `temperature: 0`, autenticación vía cabecera `x-goog-api-key`).
- `simulated`: `SimulatedPropertyExtractor` (desarrollo/pruebas locales cuando no existe API Key, marcado explícitamente con `is_simulated = true` y badge visual en la interfaz).

## 3. Salvaguardas de Seguridad y Resiliencia
- **Prevención de Prompt Injection:** La descripción se encapsula como texto no confiable dentro de delimitadores `<<< ... >>>` en el rol `user`, con instrucción del sistema que prohíbe ejecutar órdenes embebidas.
- **Rate Limiting:** Ruta `POST /ai/extract` protegida con `throttle:20,1` por usuario autenticado.
- **Timeout y fallos:** `AI_TIMEOUT=15` segundos. Ante errores HTTP (429, 500, timeout) o falta de credenciales, el error se registra en `ai_extractions` (`status = failed`) y `audit_logs` (`ai.failed`), devolviendo HTTP 503 controlado mientras el formulario manual permanece 100 % operativo.
- **Separación de payloads:** `extracted_payload` conserva la salida cruda de la IA; `confirmed_payload` almacena únicamente lo revisado y confirmado por el analista.

## 4. Estado de Verificación
- **Proveedor real Google Gemini (`gemini-3.5-flash-lite`):** **VERIFICADO EN VIVO** vía API real (`is_simulated = false`, latencia ~1.2 s), con prueba de resistencia a *prompt injection* y confirmación humana en navegador real Chrome Headless.
- **Proveedor simulado (`simulated`):** Verificado en pruebas automatizadas PHPUnit (`phpunit.xml` usa `AI_PROVIDER=simulated` para ejecución determinista sin costo).
- **Adaptador OpenAI (`openai` / `gpt-4o-mini`):** Implementado y verificado en manejo de errores HTTP con `Http::fake()`.
