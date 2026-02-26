<?php

return [

    'direction' => 'ltr',

    'buttons' => [

        'dark_mode' => [
            'label' => 'Activar modo oscuro',
        ],

        'database_notifications' => [
            'label' => 'Abrir notificaciones',
        ],

        'light_mode' => [
            'label' => 'Activar modo claro',
        ],

        'logout' => [
            'label' => 'Cerrar sesión',
        ],

        'sidebar' => [

            'collapse' => [
                'label' => 'Contraer barra lateral',
            ],

            'expand' => [
                'label' => 'Expandir barra lateral',
            ],

        ],

        'user_menu' => [
            'label' => 'Menú de usuario',
        ],

    ],

    'pages' => [

        'auth' => [

            'email_verification' => [

                'actions' => [

                    'resend_notification' => [
                        'label' => 'Reenviar',
                    ],

                ],

                'heading' => 'Verificación de correo electrónico',

                'messages' => [
                    'notification_not_received' => '¿No recibiste el correo electrónico?',
                    'notification_sent' => '¡Te hemos enviado un correo electrónico con instrucciones sobre cómo verificar tu dirección de correo electrónico!',
                ],

            ],

            'login' => [

                'actions' => [

                    'register' => [
                        'before' => 'o',
                        'label' => 'regístrate para obtener una cuenta',
                    ],

                    'request_password_reset' => [
                        'label' => '¿Olvidaste tu contraseña?',
                    ],

                ],

                'form' => [

                    'email' => [
                        'label' => 'Correo electrónico',
                    ],

                    'password' => [
                        'label' => 'Contraseña',
                    ],

                    'remember' => [
                        'label' => 'Recordarme',
                    ],

                ],

                'heading' => 'Iniciar sesión',

                'messages' => [
                    'failed' => 'Estas credenciales no coinciden con nuestros registros.',
                ],

            ],

            'password_reset' => [

                'actions' => [

                    'login' => [
                        'label' => 'volver al inicio de sesión',
                    ],

                ],

                'form' => [

                    'email' => [
                        'label' => 'Correo electrónico',
                    ],

                    'password' => [
                        'label' => 'Contraseña',
                    ],

                    'password_confirmation' => [
                        'label' => 'Confirmar contraseña',
                    ],

                ],

                'heading' => 'Restablecer contraseña',

            ],

            'register' => [

                'actions' => [

                    'login' => [
                        'before' => 'o',
                        'label' => 'inicia sesión en tu cuenta',
                    ],

                ],

                'form' => [

                    'email' => [
                        'label' => 'Correo electrónico',
                    ],

                    'name' => [
                        'label' => 'Nombre',
                    ],

                    'password' => [
                        'label' => 'Contraseña',
                    ],

                    'password_confirmation' => [
                        'label' => 'Confirmar contraseña',
                    ],

                ],

                'heading' => 'Registrarse',

            ],

            'request_password_reset' => [

                'actions' => [

                    'login' => [
                        'label' => 'volver al inicio de sesión',
                    ],

                ],

                'form' => [

                    'email' => [
                        'label' => 'Correo electrónico',
                    ],

                ],

                'heading' => 'Solicitar restablecimiento de contraseña',

                'messages' => [
                    'throttled' => 'Por favor, espera antes de intentar de nuevo.',
                ],

            ],

        ],

    ],

];
