<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Email</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            text-align: center;
        }
        h1 {
            color: #1f2937;
            margin-bottom: 20px;
            font-size: 24px;
        }
        p {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.2s;
        }
        .button:hover {
            background-color: #2563eb;
        }
        .message {
            background-color: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .logout-link {
            margin-top: 20px;
            display: block;
            color: #6b7280;
            text-decoration: none;
        }
        .logout-link:hover {
            color: #1f2937;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Verificación de Email</h1>
        
        @if (session('message'))
            <div class="message">
                {{ session('message') }}
            </div>
        @endif

        <p>
            Gracias por registrarte. Antes de continuar, por favor verifica tu dirección de email haciendo clic en el enlace que te enviamos por correo.
        </p>

        <p>
            Si no recibiste el email, puedes solicitar otro.
        </p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="button">
                Reenviar Email de Verificación
            </button>
        </form>

        <form method="POST" action="{{ route('filament.admin.auth.logout') }}" style="margin-top: 20px;">
            @csrf
            <button type="submit" class="logout-link" style="background: none; border: none; cursor: pointer;">
                Cerrar Sesión
            </button>
        </form>
    </div>
</body>
</html>
