# Diagrama Entidad-Relación (ER)

**Referencia académica:** Propuesta UTS Código `65-2026-273` (`F-DC-124`)  
**Motor objetivo:** MySQL 8.4 LTS (`InnoDB`, `utf8mb4_unicode_ci`)

```mermaid
erDiagram
    ROLES {
        bigint id PK
        varchar name
        varchar slug UK
        text description
        json permissions_json
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        bigint role_id FK
        varchar name
        varchar email UK
        varchar password
        boolean is_active
        varchar locale
        timestamp email_verified_at
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    NEGOTIATION_STATUSES {
        bigint id PK
        varchar name
        varchar slug UK
        varchar color
        tinyint sort_order
        boolean is_terminal
        text description
        timestamp created_at
        timestamp updated_at
    }

    PROPERTIES {
        bigint id PK
        varchar address
        varchar city
        varchar state
        varchar zip_code
        decimal listing_price
        decimal offer_price
        decimal arv
        decimal annual_taxes
        decimal debt_amount
        decimal area_value
        enum area_unit
        decimal area_sqm
        tinyint bedrooms
        decimal bathrooms
        varchar garage
        varchar property_condition
        longtext original_description
        varchar listing_url
        bigint negotiation_status_id FK
        text analyst_notes
        bigint assigned_user_id FK
        bigint created_by FK
        bigint updated_by FK
        int version
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    COMPARABLES {
        bigint id PK
        bigint property_id FK
        varchar address
        varchar city
        varchar state
        varchar zip_code
        decimal sale_price
        decimal area_value
        enum area_unit
        decimal area_sqm
        tinyint bedrooms
        decimal bathrooms
        varchar garage
        varchar property_condition
        decimal distance_miles
        date sale_date
        varchar source_url
        text notes
        bigint created_by FK
        bigint updated_by FK
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    PROPERTY_STATUS_HISTORIES {
        bigint id PK
        bigint property_id FK
        bigint previous_status_id FK
        bigint new_status_id FK
        bigint changed_by FK
        text notes
        timestamp changed_at
    }

    AI_EXTRACTIONS {
        bigint id PK
        bigint property_id FK
        bigint user_id FK
        varchar provider
        varchar model
        boolean is_simulated
        longtext source_description
        json extracted_payload
        json confirmed_payload
        enum status
        text error_message
        int latency_ms
        bigint confirmed_by FK
        timestamp confirmed_at
        timestamp created_at
        timestamp updated_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        varchar action
        varchar auditable_type
        bigint auditable_id
        json old_values
        json new_values
        varchar ip_address
        varchar user_agent
        timestamp created_at
    }

    EVALUATION_SESSIONS {
        bigint id PK
        varchar title
        text description
        bigint evaluator_id FK
        enum status
        timestamp started_at
        timestamp completed_at
        timestamp created_at
        timestamp updated_at
    }

    EVALUATION_RESULTS {
        bigint id PK
        bigint evaluation_session_id FK
        bigint property_id FK
        varchar reference_case_code
        enum method
        int duration_seconds
        tinyint fields_evaluated
        tinyint fields_correct
        tinyint fields_incorrect
        tinyint fields_omitted
        tinyint analyst_corrections
        tinyint total_errors
        json reference_data
        json recorded_data
        text notes
        timestamp created_at
        timestamp updated_at
    }

    ROLES ||--o{ USERS : "asigna rol"
    NEGOTIATION_STATUSES ||--o{ PROPERTIES : "define estado actual"
    USERS ||--o{ PROPERTIES : "asignado a"
    USERS ||--o{ PROPERTIES : "crea y actualiza"
    PROPERTIES ||--o{ COMPARABLES : "respalda analisis con"
    USERS ||--o{ COMPARABLES : "registra y actualiza"
    PROPERTIES ||--o{ PROPERTY_STATUS_HISTORIES : "registra historial"
    NEGOTIATION_STATUSES ||--o{ PROPERTY_STATUS_HISTORIES : "estado previo y nuevo"
    USERS ||--o{ PROPERTY_STATUS_HISTORIES : "ejecuta cambio"
    PROPERTIES ||--o{ AI_EXTRACTIONS : "se enriquece con"
    USERS ||--o{ AI_EXTRACTIONS : "solicita y confirma"
    USERS ||--o{ AUDIT_LOGS : "genera trazabilidad"
    USERS ||--o{ EVALUATION_SESSIONS : "conduce evaluacion"
    EVALUATION_SESSIONS ||--o{ EVALUATION_RESULTS : "contiene mediciones"
    PROPERTIES ||--o{ EVALUATION_RESULTS : "vincula caso"
```
