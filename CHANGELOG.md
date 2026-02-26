# Changelog

## [1.0.0] - 2026-02-25

### Características Iniciales

#### Autenticación y Usuarios
- ✅ Registro de usuarios con email + password
- ✅ Login tradicional
- ✅ Login con Google OAuth (Socialite)
- ✅ Verificación de email obligatoria (MustVerifyEmail)
- ✅ Notificación por correo en cada login exitoso
- ✅ Auditoría completa de logins (LoginAudit)

#### Gestión de Postulaciones
- ✅ CRUD completo de postulaciones laborales
- ✅ Estados: Borrador, Aplicado, Entrevista, Prueba Técnica, Oferta, Rechazado, Retirado
- ✅ Historial automático de cambios de estado
- ✅ Campos completos: cargo, empresa, fecha, salario, remoto, contacto, notas
- ✅ Programación de seguimientos con recordatorios por email
- ✅ Filtros avanzados: estado, fecha, plataforma, remoto
- ✅ Vista detallada con timeline de cambios

#### Gestión de Plataformas
- ✅ CRUD de plataformas de empleo
- ✅ Almacenamiento de credenciales encriptadas
- ✅ Visor de contraseñas con opción revelar

#### Seguridad
- ✅ Multi-tenant: cada usuario solo ve sus datos
- ✅ Policies implementadas (ApplicationPolicy, PlatformPolicy)
- ✅ Contraseñas hasheadas (bcrypt)
- ✅ Encriptación de credenciales de plataformas
- ✅ CSRF protection
- ✅ Rate limiting en login y API
- ✅ Validación robusta en formularios

#### Sistema de Notificaciones
- ✅ Email de verificación de cuenta
- ✅ Email de notificación en cada login
- ✅ Recordatorios de seguimiento programables
- ✅ Sistema de colas (queues) para emails
- ✅ Templates Markdown para emails

#### Panel de Administración (Filament)
- ✅ Dashboard con estadísticas
- ✅ Resource completo para Postulaciones
- ✅ Resource completo para Plataformas
- ✅ RelationManager para historial de estados
- ✅ Filtros avanzados y búsquedas
- ✅ Acciones rápidas (cambio de estado, etc)
- ✅ Interfaz responsive y moderna

#### Infraestructura
- ✅ Laravel 11
- ✅ PHP 8.2+
- ✅ Filament 3.2
- ✅ MySQL/MariaDB
- ✅ Queue system (database driver)
- ✅ Scheduler para tareas programadas
- ✅ Observers para automatización
- ✅ Events y Listeners para desacoplamiento

#### Testing
- ✅ Tests de autenticación
- ✅ Tests de gestión de postulaciones
- ✅ Tests de multi-tenant
- ✅ Tests de encriptación
- ✅ Factories para todos los modelos

#### Documentación
- ✅ README completo
- ✅ Guía de instalación local
- ✅ Guía de deploy en cPanel
- ✅ Checklist de seguridad
- ✅ Troubleshooting
- ✅ DEPLOY.md con comandos rápidos
- ✅ INSTALL.md simplificado

### Modelos de Base de Datos
- User (con email verification y Google OAuth)
- Platform (plataformas de empleo)
- Application (postulaciones)
- ApplicationStatusLog (historial de cambios)
- LoginAudit (auditoría de logins)

### Enums
- ApplicationStatus (estados de postulaciones)

### Observers
- ApplicationObserver (log automático de cambios de estado)

### Events & Listeners
- Login → LogSuccessfulLogin

### Mailables
- LoginNotificationMail
- FollowUpReminderMail

### Commands
- SendFollowUpReminders (ejecutado por scheduler diario)

### Políticas de Acceso
- PlatformPolicy
- ApplicationPolicy

### Configuración
- Soporte para MySQL
- Queue con database driver
- Sessions con database driver
- Cache con database driver
- SMTP para emails
- Google OAuth configurado

### Deploy
- Compatible con cPanel
- Compatible con shared hosting
- Instrucciones para Apache
- .htaccess configurado
- Permisos documentados
- Cron jobs configurados

---

## Próximas Versiones (Roadmap)

### [1.1.0] - Planificado
- [ ] Dashboard mejorado con gráficos
- [ ] Exportar postulaciones a PDF
- [ ] Exportar postulaciones a Excel
- [ ] Adjuntar documentos (CV, carta presentación)
- [ ] Más filtros y reportes

### [1.2.0] - Futuro
- [ ] API REST completa
- [ ] Integración con LinkedIn API
- [ ] Notificaciones push
- [ ] Calendario de entrevistas
- [ ] App móvil (Flutter)

---

## Notas de Actualización

### De 1.0.0 a futuras versiones
```bash
# Backup antes de actualizar
php artisan down
# Actualizar archivos
composer update
php artisan migrate
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:upgrade
php artisan up
```

---

**Desarrollado con ❤️ usando Laravel + Filament**
