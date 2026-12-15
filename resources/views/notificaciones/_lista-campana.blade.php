@forelse ($notificaciones as $notificacion)
    <a href="{{ route('notificaciones.abrir', $notificacion->id) }}"
       class="dropdown-item notif-item d-flex gap-2 py-2 border-bottom {{ $notificacion->read_at ? '' : 'no-leida' }}">
        @include('notificaciones._icono', ['datos' => $notificacion->data])
        <span class="flex-grow-1">
            <span class="d-block fw-semibold small">{{ $notificacion->data['titulo'] ?? 'Notificación' }}</span>
            <span class="d-block small text-body-secondary">{{ \Illuminate\Support\Str::limit($notificacion->data['mensaje'] ?? '', 90) }}</span>
            <span class="d-block small text-body-tertiary">{{ $notificacion->created_at->diffForHumans() }}</span>
        </span>
        @unless ($notificacion->read_at)
            <span class="badge rounded-pill bg-primary align-self-center p-1"><span class="visually-hidden">No leída</span></span>
        @endunless
    </a>
@empty
    <p class="text-center text-body-secondary small py-4 mb-0">No tienes notificaciones.</p>
@endforelse
