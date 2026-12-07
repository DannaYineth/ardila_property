# Diagrama de Despliegue en Producción

```mermaid
flowchart LR
    Users["Analistas y Administradores (Navegador Web)"]

    subgraph ProdServer["Servidor de Aplicacion Linux (Produccion)"]
        Nginx["Nginx Reverse Proxy (HTTPS / TLS 1.3)"]
        PhpFpm["PHP-FPM 8.3/8.4"]
        Laravel["Aplicacion Laravel 12 (Blade + Vite + Services + Policies)"]
        Cron["Cron / Scheduler (Respaldos diarios y mantenimiento)"]
        Logs["Logs de Aplicacion (Rotacion diaria)"]
    end

    subgraph DataTier["Capa de Datos Aislada"]
        MySQL[("MySQL 8.4 LTS (InnoDB, Transacciones, FK)")]
        BackupStore[("Almacenamiento Externo de Backups Cifrados")]
    end

    subgraph ExternalTier["Servicios Externos"]
        AiApi["API de IA Externa (OpenAI / Gemini - HTTPS)"]
    end

    Users -->|"HTTPS (443)"| Nginx
    Nginx -->|"FastCGI"| PhpFpm
    PhpFpm --> Laravel
    Laravel -->|"SQL sobre red privada"| MySQL
    Laravel -->|"HTTPS + API Key (.env)"| AiApi
    Laravel --> Logs
    Cron -->|"mysqldump --single-transaction"| MySQL
    Cron -->|"Copia cifrada"| BackupStore
```
