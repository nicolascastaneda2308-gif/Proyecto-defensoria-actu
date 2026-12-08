<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RestablecerContrasenaCiudadano extends Notification
{
    use Queueable;

    public function __construct(private readonly string $token)
    {
    }

    public function via(object $destinatario): array
    {
        return ['mail'];
    }

    public function toMail(object $destinatario): MailMessage
    {
        $enlace = route('ciudadano.contrasena.restablecer', [
            'token' => $this->token,
            'correo' => $destinatario->Correo,
        ]);

        $minutos = (int) config('auth.passwords.ciudadanos.expire', 60);

        return (new MailMessage)
            ->subject('Restablecimiento de contraseña - Defensoría del Pueblo')
            ->view(['correos.institucional', 'correos.institucional-texto'], [
                'etiqueta' => 'SEGURIDAD DE TU CUENTA',
                'titulo' => 'Restablece tu contraseña',
                'saludo' => 'Hola, ' . ($destinatario->Nombres ?? 'ciudadano') . ':',
                'parrafos' => [
                    'Recibimos una solicitud para restablecer la contraseña de tu cuenta ciudadana.',
                    'Para crear una nueva contraseña, utiliza el siguiente botón.',
                ],
                'accion' => 'Restablecer contraseña',
                'enlace' => $enlace,
                'aviso' => "Por tu seguridad, este enlace tendrá una validez de {$minutos} minutos.",
                'nota' => 'Si no solicitaste este cambio, puedes ignorar el mensaje. Tu contraseña permanecerá sin modificaciones.',
            ]);
    }
}
