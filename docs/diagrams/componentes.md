# Diagrama de Componentes y Contratos Laravel

```mermaid
flowchart LR
    subgraph AuthMod["Modulo Auth y Usuarios"]
        UserCtrl["UserController"]
        UserPol["UserPolicy"]
        UserModel["Model User / Role"]
    end

    subgraph PropMod["Modulo Propiedades y Comparables"]
        PropCtrl["PropertyController"]
        CompCtrl["ComparableController"]
        PropPol["PropertyPolicy"]
        PropSvc["PropertyService"]
        PropModel["Model Property / Comparable"]
    end

    subgraph AiMod["Modulo Extraccion IA"]
        AiCtrl["PropertyAiExtractionController"]
        AiOrch["PropertyExtractionOrchestrator"]
        SchemaVal["SchemaValidator"]
        AiInterface["Interface PropertyDescriptionExtractorInterface"]
        AiProvider["AiServiceProvider"]
        OpenAiAdp["OpenAiPropertyExtractor"]
        GeminiAdp["GeminiPropertyExtractor"]
        SimAdp["SimulatedPropertyExtractor"]
        AiModel["Model AiExtraction"]
    end

    subgraph AuditEvalMod["Modulo Auditoria, Reportes y Evaluacion"]
        AuditCtrl["AuditLogController"]
        DashCtrl["DashboardController"]
        RepCtrl["ReportController"]
        EvalCtrl["EvaluationController"]
        AuditSvc["AuditLoggerService"]
        EvalSvc["AcademicEvaluationService"]
    end

    UserCtrl --> UserPol
    UserCtrl --> UserModel
    PropCtrl --> PropPol
    PropCtrl --> PropSvc
    CompCtrl --> PropSvc
    PropSvc --> PropModel
    PropSvc --> AuditSvc
    AiCtrl --> AiOrch
    AiOrch --> AiInterface
    AiOrch --> SchemaVal
    AiOrch --> AiModel
    AiProvider -.-> AiInterface
    OpenAiAdp -.-> AiInterface
    GeminiAdp -.-> AiInterface
    SimAdp -.-> AiInterface
    EvalCtrl --> EvalSvc
    DashCtrl --> PropModel
    RepCtrl --> PropModel
    AuditCtrl --> AuditSvc
```
