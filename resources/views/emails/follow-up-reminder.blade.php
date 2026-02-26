<x-mail::message>
# Recordatorio de seguimiento

Hola **{{ $user->name }}**,

Tienes un seguimiento pendiente para la siguiente postulación:

**{{ $application->position_title }}**
@if($application->company_name)
en **{{ $application->company_name }}**
@endif

**Detalles:**
- **Fecha de aplicación:** {{ $application->application_date->format('d/m/Y') }}
- **Estado actual:** {{ $application->status->getLabel() }}
- **Fecha programada de seguimiento:** {{ $application->next_follow_up_at->format('d/m/Y H:i') }}

@if($application->contact_name)
**Contacto:** {{ $application->contact_name }}
@if($application->contact_email)
({{ $application->contact_email }})
@endif
@endif

@if($application->notes)
**Notas:**
{{ $application->notes }}
@endif

<x-mail::button :url="config('app.url') . '/admin/applications/' . $application->id">
Ver postulación
</x-mail::button>

¡Buena suerte!

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>
