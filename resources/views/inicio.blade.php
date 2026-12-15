@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<h1 class="h3 mb-1">Hola, {{ auth()->user()->name }}</h1>
<p class="text-body-secondary">Prueba las acciones de abajo: cada una envía una notificación real. Mira la campana de arriba.</p>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-bag"></i> Hacer un pedido</div>
            <div class="card-body">
                <p class="small text-body-secondary">Notifica a los administradores con <code>PedidoCreado</code>.</p>
                <form method="POST" action="{{ route('pedidos.store') }}" class="row g-2">
                    @csrf
                    <div class="col-8">
                        <select name="producto" class="form-select" aria-label="Producto">
                            @foreach ($productos as $producto => $precio)
                                <option value="{{ $producto }}">{{ $producto }} ({{ number_format($precio, 2, ',', '.') }} €)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4">
                        <input type="number" name="cantidad" value="1" min="1" max="20" class="form-control" aria-label="Cantidad">
                    </div>
                    <div class="col-12"><button class="btn btn-success">Crear pedido</button></div>
                </form>
                @if ($pedidos->isNotEmpty())
                    <ul class="small mt-3 mb-0">
                        @foreach ($pedidos as $pedido)
                            <li>#{{ $pedido->id }} · {{ $pedido->cantidad }} × {{ $pedido->producto }} · {{ number_format((float) $pedido->total, 2, ',', '.') }} €</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-chat-dots"></i> Enviar un mensaje</div>
            <div class="card-body">
                <p class="small text-body-secondary">Notifica al destinatario con <code>MensajeRecibido</code>.</p>
                <form method="POST" action="{{ route('mensajes.store') }}">
                    @csrf
                    <select name="destinatario_id" class="form-select mb-2" aria-label="Destinatario">
                        @foreach ($usuarios as $usuario)
                            <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                        @endforeach
                    </select>
                    <textarea name="texto" rows="2" class="form-control mb-2" maxlength="1000" placeholder="Escribe tu mensaje" required></textarea>
                    <button class="btn btn-primary">Enviar mensaje</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-light border mt-4 small mb-0">
    <i class="bi bi-info-circle"></i>
    Las notificaciones se envían en cola (<code>QUEUE_CONNECTION=database</code>). Si no aparecen,
    ejecuta <code>php artisan queue:work</code> en otra terminal. Los emails se guardan en
    <code>storage/logs/laravel.log</code> (<code>MAIL_MAILER=log</code>).
</div>
@endsection
