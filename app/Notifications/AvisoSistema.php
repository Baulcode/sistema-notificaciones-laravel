<?php

namespace App\Notifications;

class AvisoSistema extends NotificacionBase
{
    public const TIPO = 'aviso';

    public function __construct(
        public string $titulo,
        public string $mensaje,
        public string $estilo = 'info',
        public ?string $enlace = null,
    ) {}

    protected function datos(object $notifiable): array
    {
        return [
            'titulo' => $this->titulo,
            'mensaje' => $this->mensaje,
            'estilo' => $this->estilo,
            'enlace' => $this->enlace,
        ];
    }
}
