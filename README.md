# MyJobs Tracker - SaaS para Seguimiento de Postulaciones

Sistema completo de seguimiento de postulaciones laborales desarrollado con Laravel 11 + Filament 3.

## 📋 Características

### Funcionalidades Principales

- ✅ **Autenticación Completa**
  - Registro con email + password
  - Login con Google OAuth (Socialite)
  - Verificación de email obligatoria
  - Notificación por correo en cada login exitoso
  - Auditoría completa de inicios de sesión

- 📊 **Gestión de Postulaciones**
  - CRUD completo de postulaciones laborales
  - Seguimiento de estados (Borrador, Aplicado, Entrevista, Prueba Técnica, Oferta, Rechazado, Retirado)
  - Historial automático de cambios de estado
  - Recordatorios programables por email
  - Filtros avanzados (estado, fecha, plataforma, remoto)
  - Vista de timeline de cada postulación

- 🔐 **Gestión de Plataformas**
  - Guardar plataformas de empleo con credenciales
  - Contraseñas encriptadas en base de datos
  - Visor de contraseñas con opción "revelar"

- 📧 **Notificaciones y Recordatorios**
  - Email de verificación de cuenta
  - Email de notificación en cada login
  - Recordatorios automáticos de seguimiento
  - Todo gestionado por colas (queues)

- 🛡️ **Seguridad Multi-Tenant**
  - Cada usuario solo ve sus propios datos
  - Policies y Gates implementados
  - Validación robusta con FormRequest
  - Rate limiting en login y API

### Stack Tecnológico

- **Backend:** Laravel 11.x
- **PHP:** 8.2+
- **Base de datos:** MySQL
- **Panel Admin:** Filament 3.2
- **Auth:** Laravel Sanctum + Socialite
- **Emails:** Queue-based (database driver)

---

## 🚀 Instalación Local

### Requisitos Previos

- PHP >= 8.2
- Composer
- MySQL 5.7+ o MariaDB 10.3+
- Node.js (para assets de Filament)

### Paso 1: Clonar/Descargar el Proyecto

```bash
cd c:\laragon\www\2026\myjobs
```

### Paso 2: Instalar Dependencias

```bash
composer install
```

### Paso 3: Configurar el Entorno

```bash
# Copiar archivo .env
cp .env.example .env

# Generar application key
php artisan key:generate
```

### Paso 4: Configurar Base de Datos

Editar `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myjobs
DB_USERNAME=root
DB_PASSWORD=
```

Crear la base de datos:

```sql
CREATE DATABASE myjobs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Paso 5: Ejecutar Migraciones

```bash
php artisan migrate
```

### Paso 6: Configurar Google OAuth (Opcional pero Recomendado)

1. Ir a [Google Cloud Console](https://console.cloud.google.com/)
2. Crear un nuevo proyecto o seleccionar uno existente
3. Habilitar la API de Google+ 
4. Crear credenciales OAuth 2.0:
   - Tipo: Aplicación web
   - URI de redirección autorizada: `http://localhost/auth/google/callback`
5. Copiar Client ID y Client Secret

Editar `.env`:

```env
GOOGLE_CLIENT_ID=tu-client-id
GOOGLE_CLIENT_SECRET=tu-client-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

### Paso 7: Configurar Email (SMTP)

Editar `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@myjobs.app"
MAIL_FROM_NAME="${APP_NAME}"
```

**Nota para Gmail:** Necesitas crear una "App Password" en tu cuenta de Google.

### Paso 8: Configurar Colas (Queues)

Editar `.env`:

```env
QUEUE_CONNECTION=database
```

Ejecutar las migraciones de jobs (ya incluidas):

```bash
php artisan queue:table
php artisan migrate
```

### Paso 9: Storage Link

```bash
php artisan storage:link
```

### Paso 10: Iniciar Servidor Local

```bash
# Terminal 1: Servidor web
php artisan serve

# Terminal 2: Queue worker (para emails)
php artisan queue:work

# Terminal 3 (opcional): Scheduler (para recordatorios)
php artisan schedule:work
```

### Paso 11: Acceder a la Aplicación

- **URL:** http://localhost:8000/admin
- **Registrar** tu primera cuenta
- **Verificar** tu email (revisa logs si no hay SMTP configurado: `storage/logs/laravel.log`)

---

## 🌐 Deploy en cPanel

### Requisitos del Servidor

- PHP 8.2+ (verificar en cPanel → MultiPHP Manager)
- MySQL 5.7+
- SSH access (preferible) o File Manager
- Composer disponible en SSH

### Paso 1: Subir Archivos

**Opción A - SSH (Recomendado):**

```bash
# En tu máquina local
zip -r myjobs.zip . -x "*.git*" "node_modules/*" "vendor/*"

# Subir vía FTP/SCP al servidor

# Conectar por SSH
ssh usuario@tudominio.com
cd public_html/myjobs
unzip myjobs.zip
```

**Opción B - File Manager de cPanel:**

1. Comprimir proyecto localmente (excluir vendor/ y node_modules/)
2. Subir ZIP a cPanel File Manager
3. Extraer en directorio deseado

### Paso 2: Instalar Dependencias

```bash
cd /home/usuario/public_html/myjobs
composer install --no-dev --optimize-autoloader
```

### Paso 3: Configurar Directorio Público

En cPanel, configurar el "Document Root" del dominio para que apunte a:

```
/home/usuario/public_html/myjobs/public
```

**Rutas correctas:**

```
/home/usuario/public_html/myjobs/          ← Raíz del proyecto
/home/usuario/public_html/myjobs/public/   ← Document Root (público)
```

### Paso 4: Configurar .env

```bash
cp .env.example .env
nano .env  # o editar con File Manager
```

Configuración para producción:

```env
APP_NAME="MyJobs Tracker"
APP_ENV=production
APP_KEY=  # Generar más abajo
APP_DEBUG=false
APP_URL=https://tudominio.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=nombre_base_datos
DB_USERNAME=usuario_mysql
DB_PASSWORD=contraseña_mysql

QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.tudominio.com  # o smtp del servidor
MAIL_PORT=587
MAIL_USERNAME=noreply@tudominio.com
MAIL_PASSWORD=tu-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@tudominio.com"

GOOGLE_CLIENT_ID=tu-client-id-produccion
GOOGLE_CLIENT_SECRET=tu-client-secret-produccion
GOOGLE_REDIRECT_URI="https://tudominio.com/auth/google/callback"
```

### Paso 5: Generar Application Key

```bash
php artisan key:generate
```

### Paso 6: Crear Base de Datos en cPanel

1. Ir a **MySQL Databases** en cPanel
2. Crear nueva base de datos: `usuario_myjobs`
3. Crear usuario MySQL con contraseña segura
4. Asignar usuario a la base de datos con todos los privilegios

### Paso 7: Ejecutar Migraciones

```bash
php artisan migrate --force
```

### Paso 8: Optimizar para Producción

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize
```

### Paso 9: Configurar Permisos

```bash
chmod -R 755 storage bootstrap/cache
chown -R usuario:usuario storage bootstrap/cache
```

En cPanel File Manager:
- `storage/`: 755
- `bootstrap/cache/`: 755

### Paso 10: Configurar Cron Job para Scheduler

En cPanel → Cron Jobs, agregar:

```
* * * * * cd /home/usuario/public_html/myjobs && php artisan schedule:run >> /dev/null 2>&1
```

Este cron ejecutará el scheduler cada minuto, que a su vez ejecutará:
- Recordatorios de seguimiento (diario)
- Cualquier otra tarea programada

### Paso 11: Configurar Queue Worker

**Opción A - Supervisor (si disponible en VPS/Dedicado):**

Crear `/etc/supervisor/conf.d/myjobs-worker.conf`:

```ini
[program:myjobs-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /home/usuario/public_html/myjobs/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopassumo=600
user=usuario
numprocs=2
redirect_stderr=true
stdout_logfile=/home/usuario/public_html/myjobs/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start myjobs-worker:*
```

**Opción B - Cron Job (alternativa para shared hosting):**

Agregar en cPanel Cron Jobs (cada 5 minutos):

```
*/5 * * * * cd /home/usuario/public_html/myjobs && php artisan queue:work --stop-when-empty
```

**Nota:** Los emails se enviarán cada 5 minutos en lote.

### Paso 12: Configurar SSL (HTTPS)

En cPanel → SSL/TLS Status:
- Activar AutoSSL o instalar Let's Encrypt
- Forzar HTTPS en `.htaccess` del directorio `public/`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>
```

### Paso 13: Configurar Google OAuth para Producción

En Google Cloud Console:
- Agregar URI autorizada: `https://tudominio.com/auth/google/callback`
- Actualizar credenciales en `.env`

### Verificación Final

1. Visitar `https://tudominio.com/admin`
2. Registrar usuario
3. Verificar email
4. Probar login con Google
5. Crear una postulación de prueba
6. Verificar emails de login

---

## 🔒 Checklist de Seguridad

### Autenticación y Autorización

- [x] Contraseñas hasheadas con bcrypt/argon2
- [x] Email verification obligatoria
- [x] Rate limiting en login (5 intentos por minuto)
- [x] Policies implementadas (Platform, Application)
- [x] Multi-tenant: usuarios solo ven sus datos
- [x] OAuth Google con validación de email verificado

### Protección de Datos

- [x] Passwords de plataformas encriptados (Crypt::encryptString)
- [x] CSRF protection activada
- [x] SQL injection protegido (Eloquent ORM)
- [x] XSS protection (Blade escaping)
- [x] Validación robusta en forms (FormRequest)

### Configuración de Producción

- [x] `APP_DEBUG=false` en producción
- [x] `APP_ENV=production`
- [x] `.env` fuera de public_html
- [x] Sessions seguras (database driver)
- [x] HTTPS forzado
- [x] Headers de seguridad recomendados

### Archivos Sensibles

- [x] `.env` en `.gitignore`
- [x] Secretos no en código (usar variables de entorno)
- [x] Storage y logs protegidos
- [x] Vendor y node_modules en `.gitignore`

### Monitoreo y Auditoría

- [x] LoginAudit: registro de todos los logins
- [x] ApplicationStatusLog: historial de cambios
- [x] Logs de Laravel en `storage/logs/`

### Recomendaciones Adicionales

1. **Backups automáticos:**
   ```bash
   # Configurar en cPanel o via cron
   0 2 * * * mysqldump -u usuario -p'password' myjobs > /backups/myjobs_$(date +\%Y\%m\%d).sql
   ```

2. **Rate Limiting API:**
   Ya configurado en `bootstrap/app.php` con `throttleApi()`

3. **Actualizar dependencias regularmente:**
   ```bash
   composer update
   php artisan filament:upgrade
   ```

4. **Monitorear logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

5. **Firewall y WAF:**
   - Activar ModSecurity en cPanel si disponible
   - Configurar CloudFlare (recomendado)

---

## 📚 Estructura del Proyecto

```
myjobs/
├── app/
│   ├── Console/Commands/
│   │   └── SendFollowUpReminders.php
│   ├── Enums/
│   │   └── ApplicationStatus.php
│   ├── Filament/
│   │   ├── Resources/
│   │   │   ├── ApplicationResource.php
│   │   │   ├── ApplicationResource/
│   │   │   │   ├── Pages/
│   │   │   │   └── RelationManagers/
│   │   │   ├── PlatformResource.php
│   │   │   └── PlatformResource/Pages/
│   │   └── Widgets/
│   ├── Http/
│   │   ├── Controllers/Auth/
│   │   │   └── GoogleAuthController.php
│   │   └── Middleware/
│   ├── Listeners/
│   │   └── LogSuccessfulLogin.php
│   ├── Mail/
│   │   ├── FollowUpReminderMail.php
│   │   └── LoginNotificationMail.php
│   ├── Models/
│   │   ├── Application.php
│   │   ├── ApplicationStatusLog.php
│   │   ├── LoginAudit.php
│   │   ├── Platform.php
│   │   └── User.php
│   ├── Observers/
│   │   └── ApplicationObserver.php
│   ├── Policies/
│   │   ├── ApplicationPolicy.php
│   │   └── PlatformPolicy.php
│   └── Providers/
│       ├── AppServiceProvider.php
│       ├── AuthServiceProvider.php
│       ├── EventServiceProvider.php
│       └── Filament/AdminPanelProvider.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       └── emails/
│           ├── follow-up-reminder.blade.php
│           └── login-notification.blade.php
├── routes/
│   ├── api.php
│   ├── console.php
│   └── web.php
├── tests/
│   └── Feature/
│       ├── ApplicationManagementTest.php
│       └── AuthenticationTest.php
├── .env.example
├── composer.json
└── README.md
```

---

## 🧪 Testing

### Ejecutar Tests

```bash
# Todos los tests
php artisan test

# Tests específicos
php artisan test --filter AuthenticationTest
php artisan test --filter ApplicationManagementTest

# Con coverage (requiere Xdebug)
php artisan test --coverage
```

### Tests Incluidos

1. **AuthenticationTest:**
   - Login con Filament
   - Validación de contraseña
   - Verificación de email obligatoria
   - Acceso al panel

2. **ApplicationManagementTest:**
   - Crear postulación
   - Cambio de estado con log
   - Aislamiento multi-tenant
   - Encriptación de contraseñas en Platform

---

## 📖 Uso de la Aplicación

### Registro e Inicio de Sesión

1. **Registro:**
   - Ir a `/admin/register`
   - Llenar formulario
   - Verificar email (revisa bandeja de entrada)

2. **Login con Email:**
   - Ir a `/admin/login`
   - Email + password

3. **Login con Google:**
   - Clic en "Continuar con Google"
   - Autorizar
   - Email se marca como verificado automáticamente

### Gestionar Plataformas

1. Ir a **Plataformas** en el menú
2. Clic en **Nueva Plataforma**
3. Llenar:
   - Nombre (ej: LinkedIn)
   - URL (opcional)
   - Usuario y contraseña (opcional, se guardan encriptados)
4. Guardar

### Crear Postulación

1. Ir a **Postulaciones**
2. Clic en **Nueva Postulación**
3. Llenar información:
   - **Cargo:** Título del puesto
   - **Empresa:** Nombre de la compañía
   - **Fecha de aplicación**
   - **Estado:** Borrador, Aplicado, etc.
   - **Plataforma:** Seleccionar o crear nueva
   - **Detalles:** Salario, remoto, URL, contacto
   - **Seguimiento:** Programar fecha para recordatorio
4. Guardar

### Gestionar Estados

- **Cambio rápido:** En la tabla, clic en menú de acciones → Cambiar Estado
- **Historial:** Ver postulación → Pestaña "Historial de Estados"

### Recordatorios

- Al programar "Próximo Seguimiento", recibirás un email automático en esa fecha
- El scheduler debe estar corriendo (cron configurado)

---

## 🛠️ Comandos Artisan Útiles

```bash
# Limpiar cachés
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimizar para producción
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize

# Ver rutas
php artisan route:list

# Ejecutar migraciones
php artisan migrate
php artisan migrate:fresh  # ⚠️ Borra todo

# Queue management
php artisan queue:work
php artisan queue:listen
php artisan queue:restart

# Scheduler (local)
php artisan schedule:work
php artisan schedule:list

# Filament
php artisan filament:user  # Crear usuario admin
php artisan filament:upgrade
```

---

## 🐛 Troubleshooting

### Error: "Class not found"

```bash
composer dump-autoload
php artisan config:clear
```

### Emails no se envían

```bash
# Verificar configuración
php artisan config:show mail

# Revisar logs
tail -f storage/logs/laravel.log

# Verificar queue
php artisan queue:work
```

### Error 500 en producción

```bash
# Revisar permisos
chmod -R 755 storage bootstrap/cache

# Revisar logs
cat storage/logs/laravel.log

# Verificar .env
php artisan config:cache
```

### Google OAuth no funciona

1. Verificar URLs autorizadas en Google Console
2. Verificar `GOOGLE_REDIRECT_URI` en `.env`
3. Revisar `storage/logs/laravel.log`

---

## 📄 Licencia

MIT License - Proyecto educativo/personal

---

## 👨‍💻 Autor

Desarrollado como proyecto completo de SaaS con Laravel + Filament.

---

## 🔄 Próximas Mejoras (Roadmap)

- [ ] Dashboard con estadísticas
- [ ] Exportar postulaciones a PDF/Excel
- [ ] Adjuntar CV y cartas de presentación
- [ ] Integración con API de LinkedIn
- [ ] App móvil (Flutter/React Native)
- [ ] Notificaciones push
- [ ] Calendario de entrevistas

---

## 📞 Soporte

Para problemas o dudas:
1. Revisar este README
2. Revisar logs: `storage/logs/laravel.log`
3. Buscar en [Filament Documentation](https://filamentphp.com/docs)
4. Buscar en [Laravel Documentation](https://laravel.com/docs)

---

**¡Éxito en tu búsqueda laboral! 🚀**
