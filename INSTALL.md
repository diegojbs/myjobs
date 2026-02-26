# INSTALACIÓN RÁPIDA - MyJobs Tracker

## Para Desarrollo Local (Laragon/XAMPP/etc)

### 1. Clonar/Ubicar el proyecto
El proyecto ya está en: `c:\laragon\www\2026\myjobs`

### 2. Instalar dependencias
```bash
cd c:\laragon\www\2026\myjobs
composer install
```

### 3. Configurar entorno
```bash
# Copiar .env
copy .env.example .env

# Generar key
php artisan key:generate
```

### 4. Crear base de datos
En phpMyAdmin o MySQL:
```sql
CREATE DATABASE myjobs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Editar `.env`:
```env
DB_DATABASE=myjobs
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Ejecutar migraciones
```bash
php artisan migrate
```

### 6. (Opcional) Configurar Google OAuth
1. Ir a: https://console.cloud.google.com/
2. Crear proyecto
3. Activar Google+ API
4. Crear credenciales OAuth 2.0
5. Agregar redirect URI: `http://localhost/auth/google/callback`
6. Copiar credenciales al `.env`:
```env
GOOGLE_CLIENT_ID=tu-client-id
GOOGLE_CLIENT_SECRET=tu-secret
```

### 7. Iniciar servidores
```bash
# Terminal 1: Web server
php artisan serve

# Terminal 2: Queue worker (para emails)
php artisan queue:work

# Terminal 3: Scheduler (para recordatorios)
php artisan schedule:work
```

### 8. Acceder
- URL: http://localhost:8000/admin
- Registrar tu cuenta
- Verificar email (revisar logs si no hay SMTP)

## Para Producción (cPanel)
Ver archivo `DEPLOY.md` para instrucciones completas de deploy.

---

## Comandos Útiles

```bash
# Limpiar cachés
php artisan optimize:clear

# Crear usuario admin directo
php artisan filament:user

# Ver rutas
php artisan route:list

# Ejecutar tests
php artisan test

# Ver jobs en cola
php artisan queue:monitor
```

## Estructura de Login

1. **Email/Password**: Registro normal con verificación
2. **Google OAuth**: Login directo, email auto-verificado
3. **Notificación**: Cada login envía email con detalles

## Problemas Comunes

**Error: no such table**
```bash
php artisan migrate:fresh
```

**Emails no llegan**
- Verificar QUEUE_CONNECTION=database en .env
- Ejecutar: `php artisan queue:work`

**OAuth no funciona**
- Verificar redirect URI en Google Console
- Verificar GOOGLE_CLIENT_ID y SECRET en .env

---

¡Listo! 🚀
