@extends('layouts.app')

@section('titulo', 'Enviar aviso')

@section('contenido')
<h1 class="h3 mb-3">Enviar aviso del sistema</h1>
<form method="POST" action="{{ route('admin.avisos.store') }}" class="card" style="max-width: 640px">
    @csrf
    <div class="card-body">
        <div class="mb-3">
            <label for="destino" class="form-label">Destinatario</label>
            <select name="destino" id="destino" class="form-select">
                <option value="todos">Todos los usuarios</option>
                @foreach ($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" @selected(old('destino') == $usuario->id)>{{ $usuario->name }} ({{ $usuario->email }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control" maxlength="120" value="{{ old('titulo') }}" required>
        </div>
        <div class="mb-3">
            <label for="mensaje" class="form-label">Mensaje</label>
            <textarea name="mensaje" id="mensaje" rows="3" class="form-control" maxlength="500" required>{{ old('mensaje') }}</textarea>
        </div>
        <div class="row g-3">
            <div class="col-md-5">
                <label for="estilo" class="form-label">Tipo</label>
                <select name="estilo" id="estilo" class="form-select">
                    @foreach ($estilos as $valor => $nombre)
                        <option value="{{ $valor }}" @selected(old('estilo') === $valor)>{{ $nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-7">
                <label for="enlace" class="form-label">Enlace (opcional)</label>
                <input type="url" name="enlace" id="enlace" class="form-control" placeholder="https://" value="{{ old('enlace') }}">
            </div>
        </div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary"><i class="bi bi-send"></i> Enviar aviso</button></div>
</form>
@endsection
