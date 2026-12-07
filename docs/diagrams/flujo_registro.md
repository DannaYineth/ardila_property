# Diagrama de Flujo: Registro de Propiedad On Market y Negociación

```mermaid
flowchart TD
    Start(["Inicio: Analista identifica propiedad On Market"])
    Form["Abrir formulario de nueva propiedad"]
    HasDesc{"Tiene descripcion textual para extraer con IA?"}
    CallAI["Ejecutar extraccion IA (OpenAI / Gemini / Simulado)"]
    AiOk{"Extraccion IA exitosa y valida?"}
    Preview["Mostrar vista previa editable (area, unidad, dormitorios, banos, garaje, condicion)"]
    Confirm["Analista revisa y confirma datos sin sobrescribir sin permiso"]
    Manual["Capturar o completar atributos fisicos manualmente"]
    FinData["Ingresar datos financieros en USD (precio, oferta, ARV, taxes, deuda, direccion)"]
    Validate["Validacion estricta en FormRequest y tipos DECIMAL"]
    SaveProp["Guardar propiedad en MySQL (version = 1) + historial inicial + audit_logs"]
    AddComp{"Desea vincular propiedades comparables?"}
    SaveComp["Registrar comparable vinculado por FK property_id"]
    Eval["Analizar tabla comparativa y diferencias"]
    ChangeStatus["Actualizar estado de negociacion (verificando version optimista)"]
    Conflict{"Conflicto de version?"}
    Resolve["Mostrar alerta de conflicto y recargar version vigente"]
    AuditStatus["Persistir nuevo estado (version + 1) + property_status_histories + audit_logs"]
    EndNode(["Fin: Propiedad centralizada y trazable"])

    Start --> Form
    Form --> HasDesc
    HasDesc -->|Si| CallAI
    HasDesc -->|No| Manual
    CallAI --> AiOk
    AiOk -->|Si| Preview
    AiOk -->|No| Manual
    Preview --> Confirm
    Confirm --> FinData
    Manual --> FinData
    FinData --> Validate
    Validate --> SaveProp
    SaveProp --> AddComp
    AddComp -->|Si| SaveComp
    AddComp -->|No| Eval
    SaveComp --> Eval
    Eval --> ChangeStatus
    ChangeStatus --> Conflict
    Conflict -->|Si| Resolve
    Resolve --> ChangeStatus
    Conflict -->|No| AuditStatus
    AuditStatus --> EndNode
```
