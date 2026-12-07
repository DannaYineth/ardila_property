# Diagrama de Secuencia: Extracción Asistida por IA

```mermaid
sequenceDiagram
    actor Analista as Analista Inmobiliario
    participant UI as Vista Blade y Alpine.js
    participant Ctrl as PropertyAiExtractionController
    participant Orch as PropertyExtractionOrchestrator
    participant Adp as Extractor (OpenAI / Gemini / Simulado)
    participant Val as SchemaValidator
    participant DB as MySQL 8.4

    Analista->>UI: Pega descripcion del anuncio y pulsa Extraer con IA
    UI->>Ctrl: POST /ai/extract (CSRF + descripcion)
    Ctrl->>Ctrl: Valida sesion, Rate Limit y FormRequest
    Ctrl->>Orch: extract(descripcion, userId, propertyId)
    Orch->>Adp: extract(descripcion)

    alt Proveedor responde correctamente
        Adp-->>Orch: JSON crudo + metadatos (modelo, latencia, is_simulated)
        Orch->>Val: validate(jsonCrudo)
        alt Esquema JSON valido
            Val-->>Orch: ExtractedPropertyData normalizado
            Orch->>DB: INSERT ai_extractions (status = pending_review)
            Orch-->>Ctrl: AiExtraction + ExtractedPropertyData
            Ctrl-->>UI: 200 OK (vista previa + indicador real o simulado)
            UI-->>Analista: Muestra vista previa editable para revision humana
            Analista->>UI: Revisa, ajusta y confirma aplicar campos seleccionados
            UI->>Ctrl: POST /ai/{extraction}/confirm (confirmed_payload)
            Ctrl->>DB: UPDATE ai_extractions (status = confirmed) + audit_logs
            Analista->>UI: Guarda la propiedad en formulario
            UI->>DB: Transaccion INSERT/UPDATE properties + audit_logs
        else Esquema JSON invalido
            Val-->>Orch: AiExtractionException
            Orch->>DB: INSERT ai_extractions (status = failed)
            Ctrl-->>UI: 422 Unprocessable Entity
            UI-->>Analista: Aviso de error; continua registro manual
        end
    else Timeout o error del proveedor
        Adp-->>Orch: AiExtractionException
        Orch->>DB: INSERT ai_extractions (status = failed)
        Ctrl-->>UI: 503 Service Unavailable
        UI-->>Analista: Aviso de indisponibilidad IA; registro manual 100% activo
    end
```
