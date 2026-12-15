<?php

namespace Database\Seeders;

use App\Models\Mensaje;
use App\Models\Pedido;
use App\Models\User;
use App\Notifications\AvisoSistema;
use App\Notifications\MensajeRecibido;
use App\Notifications\PedidoCreado;
use Illuminate\Database\Seeder;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as Notificar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password', 'es_admin' => true]);
        $ana = User::create(['name' => 'Ana', 'email' => 'ana@example.com', 'password' => 'password']);
        $luis = User::create(['name' => 'Luis', 'email' => 'luis@example.com', 'password' => 'password']);

        // [destinatario, notificación, hace cuántos minutos, ¿leída?] — 15 en total
        $pedido = fn (User $u, string $p, int $c, float $precio) => Pedido::create(['user_id' => $u->id, 'producto' => $p, 'cantidad' => $c, 'total' => $precio * $c]);
        $mensaje = fn (User $de, User $para, string $t) => Mensaje::create(['remitente_id' => $de->id, 'destinatario_id' => $para->id, 'texto' => $t]);

        $notificaciones = [
            [$admin, new PedidoCreado($pedido($ana, 'Teclado mecánico', 2, 59.90)), 5, false],
            [$admin, new PedidoCreado($pedido($luis, 'Monitor 27"', 1, 219.00)), 40, false],
            [$admin, new MensajeRecibido($mensaje($ana, $admin, '¿Podéis enviar el pedido antes del viernes?')), 90, false],
            [$admin, new PedidoCreado($pedido($ana, 'Ratón inalámbrico', 3, 24.50)), 60 * 5, true],
            [$admin, new AvisoSistema('Copia de seguridad completada', 'La copia diaria de la base de datos terminó sin errores.', 'success'), 60 * 26, true],
            [$admin, new MensajeRecibido($mensaje($luis, $admin, 'Gracias por la ayuda con la factura.')), 60 * 50, true],
            [$ana, new MensajeRecibido($mensaje($luis, $ana, 'Hola Ana, ¿revisas el informe cuando puedas?')), 12, false],
            [$ana, new AvisoSistema('Mantenimiento programado', 'El sábado de 02:00 a 03:00 la aplicación no estará disponible.', 'warning'), 60 * 3, false],
            [$ana, new AvisoSistema('Bienvenida', 'Tu cuenta está lista. Configura tus preferencias de notificación.', 'info', '/preferencias'), 60 * 72, true],
            [$ana, new MensajeRecibido($mensaje($admin, $ana, 'Tu pedido ya está en camino.')), 60 * 30, true],
            [$luis, new AvisoSistema('Mantenimiento programado', 'El sábado de 02:00 a 03:00 la aplicación no estará disponible.', 'warning'), 60 * 3, false],
            [$luis, new MensajeRecibido($mensaje($ana, $luis, 'Informe revisado, todo correcto.')), 25, false],
            [$luis, new AvisoSistema('Nueva función', 'Ya puedes elegir qué notificaciones recibir por email.', 'info', '/preferencias'), 60 * 48, true],
            [$luis, new MensajeRecibido($mensaje($admin, $luis, 'Recuerda actualizar tu contraseña.')), 60 * 96, true],
            [$luis, new AvisoSistema('Bienvenida', 'Tu cuenta está lista. Configura tus preferencias de notificación.', 'info', '/preferencias'), 60 * 120, true],
        ];

        foreach ($notificaciones as [$usuario, $notificacion, $minutos, $leida]) {
            $this->guardar($usuario, $notificacion, $minutos, $leida);
        }
    }

    /** Guarda la notificación solo en la base de datos (sin cola ni email) con una fecha pasada. */
    private function guardar(User $usuario, Notification $notificacion, int $minutos, bool $leida): void
    {
        Notificar::sendNow($usuario, $notificacion, ['database']);

        $fecha = now()->subMinutes($minutos);
        $usuario->notifications()->latest()->first()->forceFill([
            'created_at' => $fecha,
            'updated_at' => $fecha,
            'read_at' => $leida ? $fecha->copy()->addMinutes(10) : null,
        ])->save();
    }
}
