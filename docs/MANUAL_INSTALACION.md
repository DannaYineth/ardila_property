# Manual de Instalación Local — Ardila Property

## 1. Requisitos Previos
- **PHP** >= 8.3 (verificado en 8.6.0) con extensiones: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `zip`, `intl`, `bcmath`.
- **Composer** >= 2.7 (verificado en 2.11.3).
- **Node.js** >= 20 y **npm** >= 10 (verificado en Node v26.6.0 / npm 11.18.0).
- **MySQL Server** 8.4 LTS (verificado en 8.4.9).
- **Git** >= 2.40.

## 2. Pasos de Instalación Reproducible
1. Ubicarse en el directorio raíz del proyecto (`Danna/`):
   ```powershell
   cd Danna
   ```
2. Instalar dependencias PHP y JavaScript:
   ```powershell
   composer install
   npm install
   ```
3. Crear el archivo `.env` a partir de `.env.example` y generar la clave de aplicación:
   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```
4. Crear las bases de datos en MySQL 8.4:
   ```sql
   CREATE DATABASE ardila_property CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE ardila_property_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
5. Configurar credenciales de base de datos y proveedor de IA en `.env`:
   - Desarrollo sin API Key: `AI_PROVIDER=simulated`
   - Producción / pruebas reales: `AI_PROVIDER=openai` (con `OPENAI_API_KEY`) o `AI_PROVIDER=gemini` (con `GEMINI_API_KEY`).
6. Ejecutar migraciones y seeders con datos ficticios de demostración:
   ```powershell
   php artisan migrate:fresh --seed
   ```
7. Compilar recursos frontend con Vite:
   ```powershell
   npm run build
   ```
8. Iniciar el servidor local:
   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```

## 3. Usuarios de Prueba (Semilla de Desarrollo)
> **Advertencia de seguridad:** Estas credenciales son exclusivamente para entornos locales de desarrollo y demostración académica. Deben cambiarse o eliminarse antes de producción.

| Perfil | Correo | Contraseña |
|---|---|---|
| **Administrador** | `admin@ardilaproperty.test` | `Admin2026*` |
| **Analista Inmobiliario** | `analista@ardilaproperty.test` | `Analista2026*` |
