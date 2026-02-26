# Arquitectura del Proyecto - MyJobs Tracker

## Visión General

SaaS multi-tenant para seguimiento de postulaciones laborales construido con Laravel 11 + Filament 3, siguiendo principios SOLID y mejores prácticas de Laravel.

---

## Arquitectura de Capas

```
┌─────────────────────────────────────────────────┐
│              PRESENTACIÓN (Filament)             │
│  - Resources (ApplicationResource, Platform)     │
│  - Pages (CRUD, Dashboard)                       │
│  - Widgets (Stats)                               │
│  - Forms, Tables, Filters, Actions               │
└─────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────┐
│            APLICACIÓN (Controllers)              │
│  - GoogleAuthController (OAuth)                  │
│  - Middleware (Auth, Verified)                   │
│  - FormRequests (validación)                     │
└─────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────┐
│              DOMINIO (Lógica Negocio)            │
│  - Models (User, Application, Platform)          │
│  - Enums (ApplicationStatus)                     │
│  - Policies (autorización)                       │
│  - Observers (eventos modelo)                    │
│  - Events & Listeners (notificaciones)           │
└─────────────────────────────────────────────────┘
                        ↓
┌─────────────────────────────────────────────────┐
│           INFRAESTRUCTURA (Persistencia)         │
│  - Migrations (esquema DB)                       │
│  - Factories (datos prueba)                      │
│  - Eloquent ORM                                  │
│  - Queue System (jobs)                           │
└─────────────────────────────────────────────────┘
```

---

## Modelos y Relaciones

```
User (usuarios)
  ├── hasMany → Platform (plataformas de empleo)
  ├── hasMany → Application (postulaciones)
  └── hasMany → LoginAudit (auditoría de logins)

Platform (plataformas)
  ├── belongsTo → User
  └── hasMany → Application

Application (postulaciones)
  ├── belongsTo → User
  ├── belongsTo → Platform
  └── hasMany → ApplicationStatusLog (historial)

ApplicationStatusLog (historial cambios estado)
  ├── belongsTo → Application
  └── belongsTo → User (quien hizo el cambio)

LoginAudit (auditoría logins)
  └── belongsTo → User
```

---

## Flujo de Autenticación

### Registro Normal
```
Usuario → Filament Register → User::create()
        → SendEmailVerificationNotification
        → Email enviado (queue)
        → Usuario verifica email
        → email_verified_at actualizado
```

### Login con Google OAuth
```
Usuario → Click "Google Sign In"
        → GoogleAuthController::redirect()
        → Google OAuth
        → GoogleAuthController::callback()
        ├── Usuario existe? → Actualizar google_id
        └── Usuario NO existe? → User::create() + email_verified_at
        → Auth::login()
        → Login Event
        → LogSuccessfulLogin Listener
        ├── LoginAudit::create()
        └── LoginNotificationMail (queue)
```

### Login Normal
```
Usuario → Filament Login
        → Authenticate
        → Check email_verified_at
        ├── NO verificado → Redirect verification prompt
        └── Verificado → Login Event
                       → LogSuccessfulLogin
                       ├── LoginAudit::create()
                       └── LoginNotificationMail (queue)
```

---

## Flujo de Gestión de Postulaciones

### Crear Postulación
```
Usuario → ApplicationResource::create()
        → Validación (Filament Forms)
        → Application::create()
        → ApplicationObserver::created()
        → ApplicationStatusLog::create() (estado inicial)
```

### Cambiar Estado
```
Usuario → Action "Cambiar Estado"
        → Application::update(['status' => $new])
        → ApplicationObserver::updating()
        ├── isDirty('status')?
        └── YES → ApplicationStatusLog::create([
                    old_status,
                    new_status,
                    changed_by_user_id,
                    changed_at
                  ])
```

### Recordatorios
```
Cron (diario) → artisan schedule:run
              → SendFollowUpReminders Command
              → Application::pendingFollowUp()
              → foreach: FollowUpReminderMail (queue)
              → next_follow_up_at = null
```

---

## Sistema de Seguridad

### Multi-Tenant por Usuario
```php
// Nivel Modelo (Global Scope)
Application::where('user_id', Auth::id())

// Nivel Policy
ApplicationPolicy::view($user, $application)
    → return $application->user_id === $user->id;

// Nivel Filament Resource
protected static function getEloquentQuery()
    → parent::getEloquentQuery()
            ->where('user_id', Auth::id())
```

### Encriptación de Datos Sensibles
```php
// Platform::setPlatformPasswordAttribute()
Crypt::encryptString($value)

// Platform::getPlatformPasswordAttribute()
Crypt::decryptString($value)
```

### Rate Limiting
```php
// bootstrap/app.php
$middleware->throttleApi(); // 60 req/min

// Login: 5 intentos/min (Filament default)
```

---

## Sistema de Notificaciones

### Email Verification
```
Laravel Default → Illuminate\Auth\Notifications\VerifyEmail
```

### Login Notification
```
Login Event → LogSuccessfulLogin Listener
            → LoginNotificationMail::queue()
            → Queue Worker procesa
            → SMTP envía email
```

### Follow-up Reminders
```
Scheduler (daily) → SendFollowUpReminders Command
                  → FollowUpReminderMail::queue()
                  → Queue Worker procesa
```

---

## Sistema de Colas (Queues)

### Configuración
- Driver: `database`
- Tabla: `jobs`
- Connection: Mismo que DB principal

### Jobs Automáticos
- LoginNotificationMail (cada login)
- FollowUpReminderMail (scheduler diario)
- VerifyEmail (cada registro)

### Procesamiento
```bash
# Desarrollo
php artisan queue:work

# Producción (Supervisor)
[program:myjobs-worker]
command=php artisan queue:work --tries=3

# Producción (Cron - alternativa)
*/5 * * * * php artisan queue:work --stop-when-empty
```

---

## Filament Resources

### PlatformResource
- Forms: Create/Edit plataforma
- Table: Lista con filtros
- Actions: Edit, Delete
- Security: Scoped por user_id

### ApplicationResource
- Forms: Create/Edit postulación (formulario extenso)
- Table: Lista con filtros avanzados (estado, fecha, plataforma, remoto)
- Infolist: Vista detallada
- RelationManager: StatusLogsRelationManager (timeline)
- Actions: View, Edit, Delete, Change Status
- Filters: Status, Platform, Remote, Date Range, Trashed
- Security: Scoped por user_id

---

## Patrón Observer

### ApplicationObserver
```php
creating($application)
    → Asignar status default si vacío

created($application)
    → ApplicationStatusLog::create() (inicial)

updating($application)
    → if isDirty('status')
    → ApplicationStatusLog::create() (cambio)
```

**Registrado en:** `AppServiceProvider::boot()`

---

## Patrón Events & Listeners

### Registered Event
- Listener: `SendEmailVerificationNotification` (Laravel default)

### Login Event
- Listener: `LogSuccessfulLogin`
  - Crea `LoginAudit`
  - Envía `LoginNotificationMail` (queue)

**Registrado en:** `EventServiceProvider::$listen`

---

## Testing Strategy

### Feature Tests
- `AuthenticationTest`: Login, verificación email
- `ApplicationManagementTest`: CRUD, multi-tenant, encriptación

### Factories
- `UserFactory`: Usuarios con/sin verificación, con/sin Google
- `PlatformFactory`: Plataformas con credenciales
- `ApplicationFactory`: Postulaciones con estados variados

### Ejecución
```bash
php artisan test
php artisan test --filter AuthenticationTest
```

---

## Decisiones Técnicas

### ¿Por qué Filament?
- Admin panel completo sin escribir vistas
- Forms/Tables declarativos
- Integración perfecta con Laravel
- Customizable pero rápido de implementar

### ¿Por qué Database para Queues?
- No requiere Redis/Beanstalk
- Compatible con shared hosting/cPanel
- Suficiente para este volumen

### ¿Por qué Observers en lugar de Events?
- Observers: Lógica acoplada al modelo (status logs)
- Events: Lógica desacoplada (emails)
- Ambos tienen su lugar

### ¿Por qué Crypt en lugar de Hash para passwords de plataforma?
- Hash es one-way (no recuperable)
- Crypt es reversible (necesario para mostrar password)
- Laravel `Crypt` usa AES-256-CBC (seguro)

### ¿Por qué Policies en lugar de Gates?
- Policies: Autorización basada en modelos
- Gates: Autorización basada en acciones
- Policies más apropiadas para CRUD

---

## Optimizaciones para Producción

### Cacheo
```bash
php artisan config:cache    # Cachea config
php artisan route:cache     # Cachea rutas
php artisan view:cache      # Cachea vistas
php artisan filament:optimize  # Optimiza Filament
```

### Composer
```bash
composer install --no-dev --optimize-autoloader
```

### Índices DB
- `users`: email, google_id
- `platforms`: user_id, (user_id + name)
- `applications`: user_id, platform_id, status, application_date, next_follow_up_at
- `application_status_logs`: application_id, changed_at
- `login_audits`: user_id, logged_in_at

---

## Monitoreo y Logs

### Laravel Logs
- Path: `storage/logs/laravel.log`
- Driver: `daily` (rotan cada día)
- Level: `debug` (dev) / `error` (prod)

### Queue Monitoring
```bash
php artisan queue:monitor
php artisan queue:failed
php artisan queue:retry {id}
```

### Scheduler Verification
```bash
php artisan schedule:list
php artisan schedule:run    # Test manual
```

---

## Escalabilidad

### Actual (Small)
- Usuarios: < 1,000
- Postulaciones: < 100,000
- Queue: Database (suficiente)
- Cache: Database (suficiente)

### Futuro (Medium)
- Usuarios: 1,000 - 10,000
- Mejoras recomendadas:
  - Cache → Redis
  - Queue → Redis
  - Session → Redis
  - CDN para assets

### Futuro (Large)
- Usuarios: > 10,000
- Mejoras recomendadas:
  - Database sharding por user_id
  - Queue → AWS SQS
  - Storage → S3
  - Load balancer
  - Horizon para queue monitoring

---

## Mantenimiento

### Actualizar Laravel
```bash
composer update laravel/framework
php artisan migrate
php artisan optimize:clear
```

### Actualizar Filament
```bash
composer update filament/filament
php artisan filament:upgrade
php artisan optimize:clear
```

### Limpiar datos antiguos
```sql
-- Limpiar login audits antiguos (> 6 meses)
DELETE FROM login_audits WHERE logged_in_at < DATE_SUB(NOW(), INTERVAL 6 MONTH);

-- Limpiar postulaciones soft-deleted (> 1 año)
DELETE FROM applications WHERE deleted_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

---

## Referencias

- [Laravel Documentation](https://laravel.com/docs/11.x)
- [Filament Documentation](https://filamentphp.com/docs/3.x)
- [Socialite Documentation](https://laravel.com/docs/11.x/socialite)
- [Laravel Best Practices](https://github.com/alexeymezenin/laravel-best-practices)

---

**Arquitectura diseñada para ser mantenible, escalable y segura.**
