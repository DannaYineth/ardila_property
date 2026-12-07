# Manual de Despliegue en Producción — Ardila Property

## 1. Arquitectura de Servidor Recomendada
- **SO:** Ubuntu 24.04 LTS (o servidor Linux compatible con Laravel).
- **Servidor Web:** Nginx + PHP-FPM 8.3/8.4.
- **Base de datos:** MySQL 8.4 LTS aislado en `127.0.0.1` o red privada.
- **TLS/HTTPS:** Certificado Let's Encrypt (Certbot) con TLS 1.2/1.3 y redirección forzada HTTP → HTTPS.

## 2. Variables de Entorno Obligatorias en Producción (`.env`)
```ini
APP_NAME="Ardila Property"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://app.ardilaproperty.com
APP_LOCALE=es

LOG_CHANNEL=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ardila_property
DB_USERNAME=ardila_user
DB_PASSWORD=<CONTRASEÑA_SEGURA>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

AI_PROVIDER=openai
OPENAI_API_KEY=<CLAVE_PRIVADA>
OPENAI_MODEL=gpt-4o-mini
AI_TIMEOUT=15
```
> **Importante:** Nunca habilitar `APP_DEBUG=true` ni `AI_PROVIDER=simulated` en producción, ni incluir `.env` o `F-DC-124.doc` en el repositorio.

## 3. Configuración Ejemplo de Nginx
```nginx
server {
    listen 443 ssl http2;
    server_name app.ardilaproperty.com;
    root /var/www/ardila-property/public;
    index index.php;

    ssl_certificate /etc/letsencrypt/live/app.ardilaproperty.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/app.ardilaproperty.com/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## 4. Procedimiento de Despliegue
```bash
php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan up
```

## 5. Respaldos Automatizados de MySQL (Cron Diario)
```bash
0 2 * * * mysqldump --single-transaction --routines --triggers -u ardila_backup -p"$MYSQL_BACKUP_PWD" ardila_property | gzip > /var/backups/ardila/ardila_$(date +\%F).sql.gz
```
Retención recomendada: 30 días en almacenamiento externo cifrado con prueba mensual de restauración.

## 6. Procedimiento de Reversión (Rollback)
1. Activar modo mantenimiento (`php artisan down`).
2. Restaurar el commit/release anterior (`git checkout <tag-anterior>`), reinstalar dependencias y limpiar cachés (`php artisan optimize:clear`).
3. Si hubo migración de esquema, ejecutar `php artisan migrate:rollback --step=1 --force` o restaurar el volcado previo (`gunzip < backup.sql.gz | mysql ardila_property`).
4. Reactivar servicio (`php artisan up`) y verificar `/up` y el flujo de login.
