<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Base común: se envía en cola y cada usuario elige por qué canales la recibe.
 * Las hijas definen TIPO y datos(): título, mensaje, estilo (info, success, warning) y enlace.
 */
abstract class NotificacionBase extends Notification implements ShouldQueue
{
    use Queueable;

    /** Clave de User::TIPOS. */
    public const TIPO = '';

    abstract protected function datos(object $notifiable): array;

    /** Canales según las preferencias del usuario: ['database', 'mail'], solo uno o ninguno. */
    public function via(object $notifiable): array
    {
        return $notifiable->canalesPara(static::TIPO);
    }

    /** Lo que se guarda en la columna "data" de la tabla notifications. */
    public function toDatabase(object $notifiable): array
    {
        return ['tipo' => static::TIPO, 'estilo' => 'info', 'enlace' => null, ...$this->datos($notifiable)];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $datos = $this->toDatabase($notifiable);

        $correo = (new MailMessage)
            ->subject($datos['titulo'])
            ->greeting('Hola, '.$notifiable->name)
            ->line($datos['mensaje']);

        if ($datos['enlace']) {
            $correo->action('Ver en la aplicación', $datos['enlace']);
        }

        return $correo->salutation('Un saludo, '.config('app.name'));
    }
}
