@php
    [$icono, $color] = match ($datos['tipo'] ?? null) {
        'pedido' => ['bi-bag-check', 'success'],
        'mensaje' => ['bi-chat-dots', 'primary'],
        default => match ($datos['estilo'] ?? 'info') {
            'warning' => ['bi-exclamation-triangle', 'warning'],
            'success' => ['bi-check-circle', 'success'],
            default => ['bi-info-circle', 'info'],
        },
    };
@endphp
<span class="notif-icono rounded-circle d-inline-flex align-items-center justify-content-center bg-{{ $color }}-subtle text-{{ $color }}-emphasis">
    <i class="bi {{ $icono }}"></i>
</span>
