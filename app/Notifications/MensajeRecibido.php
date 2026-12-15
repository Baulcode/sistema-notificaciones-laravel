<?php

namespace App\Notifications;

use App\Models\Mensaje;
use Illuminate\Support\Str;

class MensajeRecibido extends NotificacionBase
{
    public const TIPO = 'mensaje';

    public function __construct(public Mensaje $mensaje) {}

    protected function datos(object $notifiable): array
    {
        return [
            'titulo' => 'Mensaje de '.$this->mensaje->remitente->name,
            'mensaje' => Str::limit($this->mensaje->texto, 140),
            'estilo' => 'info',
            'enlace' => route('inicio'),
        ];
    }
}
