# Diagrama de Arquitectura en Capas

```mermaid
flowchart TD
    subgraph L1["1. Capa de Cliente (Navegador Web)"]
        Browser["Navegador Web (Tailwind CSS + Alpine.js + Chart.js + Lucide Icons)"]
    end

    subgraph L2["2. Capa de Presentacion (Laravel Blade + Vite)"]
        Blade["Vistas Blade y Componentes Reutilizables"]
        I18n["Localizacion Bilingue (lang/es y lang/en)"]
        Vite["Activos Compilados (Vite)"]
    end

    subgraph L3["3. Capa de Aplicacion (HTTP y Seguridad)"]
        Router["Rutas Web y Middleware (Auth, CSRF, SetLocale, Throttle)"]
        FormReq["Form Requests (Validacion de Entrada)"]
        Policies["Policies y Gates (Autorizacion RBAC)"]
        Controllers["Controladores Delgados"]
    end

    subgraph L4["4. Capa de Dominio y Servicios"]
        PropSvc["PropertyService y ComparableService"]
        AuditSvc["AuditLoggerService"]
        EvalSvc["AcademicEvaluationService"]
        AiOrch["PropertyExtractionOrchestrator y SchemaValidator"]
        AiContract["Contrato PropertyDescriptionExtractorInterface"]
    end

    subgraph L5["5. Capa de Persistencia e Integraciones Externas"]
        Eloquent["Modelos Eloquent ORM (Transacciones + Optimistic Locking)"]
        MySQL[("MySQL 8.4 (InnoDB, FK, DECIMAL, version)")]
        Adapters["Adaptadores IA (OpenAI / Gemini / SimulatedPropertyExtractor)"]
        ExternalAI["API Externa de IA (HTTPS / JSON)"]
    end

    Browser --> Router
    Router --> Blade
    Blade --> I18n
    Blade --> Vite
    Router --> FormReq
    FormReq --> Policies
    Policies --> Controllers

    Controllers --> PropSvc
    Controllers --> AiOrch
    Controllers --> AuditSvc
    Controllers --> EvalSvc

    PropSvc --> Eloquent
    PropSvc --> AuditSvc
    AuditSvc --> Eloquent
    EvalSvc --> Eloquent
    Eloquent --> MySQL

    AiOrch --> AiContract
    AiOrch --> Eloquent
    AiContract --> Adapters
    Adapters --> ExternalAI
```
