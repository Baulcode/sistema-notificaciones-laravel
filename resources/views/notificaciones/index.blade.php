@extends('layouts.app')

@section('titulo', 'Mis notificaciones')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Mis notificaciones</h1>
    <div class="d-flex gap-2">
        <div class="btn-group">
            @foreach (['' => 'Todas', 'no-leidas' => 'No leídas', 'leidas' => 'Leídas'] as $valor => $nombre)
                <a href="{{ route('notificaciones.index', array_filter(['estado' => $valor])) }}"
                   class="btn btn-outline-secondary btn-sm {{ ($estado ?? '') === $valor ? 'active' : '' }}">{{ $nombre }}</a>
            @endforeach
        </div>
        <form method="POST" action="{{ route('notificaciones.leer-todas') }}">@csrf
            <button class="btn btn-primary btn-sm"><i class="bi bi-check2-all"></i> Marcar todas como leídas</button>
        </form>
    </div>
</div>

<div class="card">
    <ul class="list-group list-group-flush">
        @forelse ($notificaciones as $notificacion)
            <li class="list-group-item d-flex gap-3 align-items-start {{ $notificacion->read_at ? '' : 'notif-item no-leida' }}">
                @include('notificaciones._icono', ['datos' => $notificacion->data])
                <div class="flex-grow-1">
                    <a href="{{ route('notificaciones.abrir', $notificacion->id) }}" class="fw-semibold text-decoration-none">{{ $notificacion->data['titulo'] ?? 'Notificación' }}</a>
                    @unless ($notificacion->read_at)<span class="badge text-bg-primary ms-1">Nueva</span>@endunless
                    <div class="text-body-secondary">{{ $notificacion->data['mensaje'] ?? '' }}</div>
                    <small class="text-body-tertiary" title="{{ $notificacion->created_at->format('d/m/Y H:i') }}">{{ $notificacion->created_at->diffForHumans() }}</small>
                </div>
                <div class="d-flex gap-1">
                    @unless ($notificacion->read_at)
                        <form method="POST" action="{{ route('notificaciones.leida', $notificacion->id) }}">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-secondary" title="Marcar como leída"><i class="bi bi-check2"></i></button>
                        </form>
                    @endunless
                    <form method="POST" action="{{ route('notificaciones.destroy', $notificacion->id) }}" onsubmit="return confirm('¿Eliminar esta notificación?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </li>
        @empty
            <li class="list-group-item text-center text-body-secondary py-5">No hay notificaciones{{ $estado ? ' en este filtro' : '' }}.</li>
        @endforelse
    </ul>
</div>

<div class="mt-3">{{ $notificaciones->links() }}</div>
@endsection
