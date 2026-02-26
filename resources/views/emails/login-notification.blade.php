<x-mail::message>
# Nuevo inicio de sesión detectado

Hola **{{ $user->name }}**,

Detectamos un nuevo inicio de sesión en tu cuenta de {{ config('app.name') }}.

**Detalles del inicio de sesión:**

- **Fecha y hora:** {{ $loginAudit->logged_in_at->format('d/m/Y H:i:s') }}
- **Dirección IP:** {{ $loginAudit->ip_address }}
- **Navegador:** {{ $loginAudit->user_agent }}
- **Método:** {{ $loginAudit->login_method === 'google' ? 'Google OAuth' : 'Email/Password' }}

Si no fuiste tú, te recomendamos cambiar tu contraseña inmediatamente y revisar tu cuenta.

<x-mail::button :url="config('app.url')">
Ir a mi cuenta
</x-mail::button>

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>
