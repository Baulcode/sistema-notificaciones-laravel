<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use App\Models\Pedido;
use App\Models\User;
use App\Notifications\MensajeRecibido;
use App\Notifications\PedidoCreado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Panel de inicio con dos acciones de ejemplo que disparan notificaciones. */
class InicioController extends Controller
{
    public const PRODUCTOS = ['Teclado mecánico' => 59.90, 'Ratón inalámbrico' => 24.50, 'Monitor 27"' => 219.00];

    public function index(Request $request): View
    {
        return view('inicio', [
            'usuarios' => User::whereKeyNot($request->user()->id)->orderBy('name')->get(),
            'pedidos' => $request->user()->pedidos()->latest()->limit(5)->get(),
            'productos' => self::PRODUCTOS,
        ]);
    }

    /** Crea un pedido y avisa a todos los administradores. */
    public function pedido(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto' => ['required', Rule::in(array_keys(self::PRODUCTOS))],
            'cantidad' => ['required', 'integer', 'between:1,20'],
        ]);

        $pedido = $request->user()->pedidos()->create([
            ...$datos,
            'total' => self::PRODUCTOS[$datos['producto']] * $datos['cantidad'],
        ]);

        Notification::send(User::admins()->get(), new PedidoCreado($pedido));

        return back()->with('ok', "Pedido #{$pedido->id} creado. Los administradores han sido notificados.");
    }

    /** Envía un mensaje a otro usuario y le notifica. */
    public function mensaje(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'destinatario_id' => ['required', 'integer', Rule::exists('users', 'id'), Rule::notIn([$request->user()->id])],
            'texto' => ['required', 'string', 'max:1000'],
        ]);

        $mensaje = Mensaje::create([...$datos, 'remitente_id' => $request->user()->id]);
        $mensaje->destinatario->notify(new MensajeRecibido($mensaje));

        return back()->with('ok', 'Mensaje enviado a '.$mensaje->destinatario->name.'.');
    }
}
