<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AvisoSistema;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AvisoController extends Controller
{
    public const ESTILOS = ['info' => 'Información', 'success' => 'Éxito', 'warning' => 'Alerta'];

    public function create(): View
    {
        return view('admin.avisos', [
            'usuarios' => User::orderBy('name')->get(),
            'estilos' => self::ESTILOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'destino' => ['required', 'regex:/^(todos|\d+)$/'],
            'titulo' => ['required', 'string', 'max:120'],
            'mensaje' => ['required', 'string', 'max:500'],
            'estilo' => ['required', Rule::in(array_keys(self::ESTILOS))],
            'enlace' => ['nullable', 'url', 'max:255'],
        ]);

        $destinatarios = $datos['destino'] === 'todos'
            ? User::all()
            : User::whereKey($datos['destino'])->get();

        if ($destinatarios->isEmpty()) {
            return back()->withErrors(['destino' => 'Elige un usuario válido o «Todos».'])->withInput();
        }

        Notification::send($destinatarios, new AvisoSistema(
            $datos['titulo'], $datos['mensaje'], $datos['estilo'], $datos['enlace'] ?? null
        ));

        return back()->with('ok', 'Aviso enviado a '.trans_choice('{1} 1 usuario|[2,*] :count usuarios', $destinatarios->count()).'.');
    }
}
