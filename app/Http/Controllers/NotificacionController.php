<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

/**
 * Notificaciones del usuario conectado. Todas se buscan con $user->notifications(),
 * así nadie puede leer ni tocar las de otro usuario.
 */
class NotificacionController extends Controller
{
    public function index(Request $request): View
    {
        $estado = $request->query('estado');

        $notificaciones = $request->user()->notifications()
            ->when($estado === 'no-leidas', fn ($q) => $q->whereNull('read_at'))
            ->when($estado === 'leidas', fn ($q) => $q->whereNotNull('read_at'))
            ->paginate(10)
            ->withQueryString();

        return view('notificaciones.index', compact('notificaciones', 'estado'));
    }

    /** Datos de la campana (polling): contador y las 5 últimas ya renderizadas. */
    public function resumen(Request $request): JsonResponse
    {
        $usuario = $request->user();

        return response()->json([
            'no_leidas' => $usuario->unreadNotifications()->count(),
            'html' => view('notificaciones._lista-campana', [
                'notificaciones' => $usuario->notifications()->limit(5)->get(),
            ])->render(),
        ]);
    }

    /** Abre una notificación: la marca como leída y lleva a su enlace. */
    public function abrir(Request $request, string $id): RedirectResponse
    {
        $notificacion = $this->buscar($request, $id);
        $notificacion->markAsRead();

        return redirect($notificacion->data['enlace'] ?? route('notificaciones.index'));
    }

    public function leida(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $this->buscar($request, $id)->markAsRead();

        return $request->expectsJson() ? response()->json(['ok' => true]) : back();
    }

    public function leerTodas(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back()->with('ok', 'Todas las notificaciones están marcadas como leídas.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $this->buscar($request, $id)->delete();

        return back()->with('ok', 'Notificación eliminada.');
    }

    private function buscar(Request $request, string $id): DatabaseNotification
    {
        return $request->user()->notifications()->findOrFail($id);
    }
}
