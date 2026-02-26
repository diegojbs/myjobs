# Guía de Deploy Rápido - cPanel

## Pre-requisitos
- Acceso SSH al servidor
- PHP 8.2+ configurado
- Composer instalado
- Base de datos MySQL creada

## Comandos Rápidos

### 1. Preparar archivos localmente
```bash
# Limpiar y optimizar
composer install --no-dev --optimize-autoloader
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Crear archivo ZIP (excluir innecesarios)
zip -r myjobs.zip . -x "*.git*" "node_modules/*" "tests/*" "storage/logs/*"
```

### 2. Subir al servidor
```bash
# Via SCP
scp myjobs.zip usuario@servidor.com:/home/usuario/public_html/

# Via SSH
ssh usuario@servidor.com
cd /home/usuario/public_html/
unzip myjobs.zip -d myjobs
cd myjobs
```

### 3. Configurar en el servidor
```bash
# Copiar .env
cp .env.example .env
nano .env  # Editar configuración

# Generar key
php artisan key:generate

# Instalar dependencias (si no se hizo localmente)
composer install --no-dev --optimize-autoloader

# Ejecutar migraciones
php artisan migrate --force

# Crear storage link
php artisan storage:link

# Optimizar
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize

# Permisos
chmod -R 755 storage bootstrap/cache
```

### 4. Configurar Document Root en cPanel
Ir a: **Dominios → Administrar → Document Root**

Cambiar a: `/home/usuario/public_html/myjobs/public`

### 5. Configurar Cron Jobs
En cPanel → Cron Jobs:

**Scheduler (cada minuto):**
```
* * * * * cd /home/usuario/public_html/myjobs && php artisan schedule:run >> /dev/null 2>&1
```

**Queue Worker (cada 5 minutos - alternativa a Supervisor):**
```
*/5 * * * * cd /home/usuario/public_html/myjobs && php artisan queue:work --stop-when-empty
```

### 6. Variables de entorno importantes (.env)
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=usuario_myjobs
DB_USERNAME=usuario_mysql
DB_PASSWORD=password_seguro

QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=mail.tudominio.com
MAIL_PORT=587
MAIL_USERNAME=noreply@tudominio.com
MAIL_PASSWORD=password_email

GOOGLE_CLIENT_ID=...
GOOGLE_CLIENT_SECRET=...
GOOGLE_REDIRECT_URI=https://tudominio.com/auth/google/callback
```

### 7. Verificar instalación
```bash
# Revisar permisos
ls -la storage bootstrap/cache

# Revisar logs si hay error
tail -f storage/logs/laravel.log

# Test de conexión DB
php artisan tinker
>>> \DB::connection()->getPdo();

# Listar rutas
php artisan route:list
```

### 8. Troubleshooting común

**Error 500:**
```bash
php artisan config:clear
php artisan cache:clear
chmod -R 755 storage bootstrap/cache
```

**Base de datos no conecta:**
- Verificar que el usuario MySQL tenga permisos
- Verificar DB_HOST (puede ser 'localhost' o IP)
- Revisar `storage/logs/laravel.log`

**OAuth Google no funciona:**
- Agregar dominio en Google Console: https://tudominio.com/auth/google/callback
- Verificar GOOGLE_REDIRECT_URI en .env

**Emails no se envían:**
```bash
# Verificar configuración
php artisan config:show mail

# Ejecutar worker manualmente
php artisan queue:work --once

# Ver jobs pendientes
php artisan queue:monitor

# Revisar failed jobs
php artisan queue:failed
```

**Scheduler no ejecuta:**
- Verificar que el cron está configurado correctamente
- Ejecutar manualmente: `php artisan schedule:run`
- Ver schedule: `php artisan schedule:list`

### 9. Actualizar la aplicación
```bash
# Subir nuevos archivos
cd /home/usuario/public_html/myjobs
git pull  # si usas git
# o subir archivos manualmente

# Ejecutar actualizaciones
composer install --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize
php artisan queue:restart
```

### 10. Backup automático
Crear script en `/home/usuario/scripts/backup-myjobs.sh`:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/home/usuario/backups"

# Backup DB
mysqldump -u usuario -p'password' usuario_myjobs > $BACKUP_DIR/db_$DATE.sql

# Backup archivos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /home/usuario/public_html/myjobs

# Limpiar backups antiguos (más de 7 días)
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete
```

Configurar en cron (diario a las 2AM):
```
0 2 * * * /home/usuario/scripts/backup-myjobs.sh
```

---

## Checklist de Deploy

- [ ] Archivos subidos al servidor
- [ ] Composer dependencies instaladas
- [ ] .env configurado correctamente
- [ ] APP_KEY generada
- [ ] Base de datos creada y configurada
- [ ] Migraciones ejecutadas
- [ ] Document Root apuntando a /public
- [ ] storage:link ejecutado
- [ ] Permisos correctos (755 en storage y bootstrap/cache)
- [ ] Caché optimizado (config, route, view)
- [ ] Filament optimizado
- [ ] Cron scheduler configurado
- [ ] Queue worker configurado (cron o supervisor)
- [ ] SSL/HTTPS configurado
- [ ] Google OAuth configurado con URL de producción
- [ ] SMTP para emails configurado
- [ ] Backups configurados

---

## Soporte

Si encuentras problemas:
1. Revisar `storage/logs/laravel.log`
2. Ejecutar `php artisan config:clear`
3. Verificar permisos de archivos
4. Verificar versión de PHP en cPanel

¡Listo para producción! 🚀
