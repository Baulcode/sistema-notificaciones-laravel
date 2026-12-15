<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PreferenciaController extends Controller
{
    public function edit(Request $request): View
    {
        return view('preferencias', ['usuario' => $request->user()]);
    }

    /** Guarda la matriz tipo × canal; una casilla sin marcar = no recibir. */
    public function update(Request $request): RedirectResponse
    {
        $request->validate(['preferencias' => ['nullable', 'array']]);

        $preferencias = [];
        foreach (array_keys(User::TIPOS) as $tipo) {
            foreach (array_keys(User::CANALES) as $canal) {
                $preferencias[$tipo][$canal] = $request->boolean("preferencias.$tipo.$canal");
            }
        }

        $request->user()->update(['preferencias' => $preferencias]);

        return back()->with('ok', 'Preferencias guardadas.');
    }
}
