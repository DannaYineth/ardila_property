# Diagrama de Casos de Uso

```mermaid
flowchart LR
    Analista(["Analista Inmobiliario"])
    Admin(["Administrador"])

    subgraph Sistema["Sistema Web de Analisis Inmobiliario - Ardila Property"]
        subgraph ModAuth["Autenticacion y Preferencias"]
            UC1["Iniciar y cerrar sesion"]
            UC2["Cambiar idioma de interfaz (ES / EN)"]
        end

        subgraph ModProp["Gestion de Propiedades On Market"]
            UC3["Registrar propiedad On Market"]
            UC4["Consultar y filtrar propiedades"]
            UC5["Editar propiedad con control de version"]
            UC6["Actualizar estado de negociacion"]
        end

        subgraph ModAI["Extraccion Asistida por IA"]
            UC7["Extraer atributos desde descripcion textual"]
            UC8["Revisar vista previa y confirmar datos extraidos"]
        end

        subgraph ModComp["Propiedades Comparables"]
            UC9["Registrar y gestionar comparables vinculados"]
            UC10["Consultar tabla comparativa y diferencias"]
        end

        subgraph ModRep["Analitica, Reportes y Evaluacion"]
            UC11["Visualizar dashboard de KPIs reales"]
            UC12["Exportar reportes a CSV"]
            UC16["Ejecutar evaluacion academica Manual vs IA"]
        end

        subgraph ModAdmin["Administracion y Auditoria"]
            UC13["Gestionar cuentas y roles de usuarios"]
            UC14["Consultar bitacora inmutable de auditoria"]
            UC15["Consultar metricas y logs de extraccion IA"]
        end
    end

    Analista --> UC1
    Analista --> UC2
    Analista --> UC3
    Analista --> UC4
    Analista --> UC5
    Analista --> UC6
    Analista --> UC7
    Analista --> UC8
    Analista --> UC9
    Analista --> UC10
    Analista --> UC11
    Analista --> UC12
    Analista --> UC16

    Admin --> UC1
    Admin --> UC2
    Admin --> UC4
    Admin --> UC11
    Admin --> UC12
    Admin --> UC13
    Admin --> UC14
    Admin --> UC15
    Admin --> UC16
```
