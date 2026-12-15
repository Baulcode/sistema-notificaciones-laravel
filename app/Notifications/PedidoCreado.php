<?php

namespace App\Notifications;

use App\Models\Pedido;

class PedidoCreado extends NotificacionBase
{
    public const TIPO = 'pedido';

    public function __construct(public Pedido $pedido) {}

    protected function datos(object $notifiable): array
    {
        return [
            'titulo' => "Nuevo pedido #{$this->pedido->id}",
            'mensaje' => "{$this->pedido->user->name} ha pedido {$this->pedido->cantidad} × {$this->pedido->producto} "
                .'('.number_format((float) $this->pedido->total, 2, ',', '.').' €).',
            'estilo' => 'success',
            'enlace' => route('inicio'),
        ];
    }
}
