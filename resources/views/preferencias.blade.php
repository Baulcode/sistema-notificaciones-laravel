@extends('layouts.app')

@section('titulo', 'Preferencias')

@section('contenido')
<h1 class="h3 mb-3">Preferencias de notificación</h1>
<form method="POST" action="{{ route('preferencias.update') }}" class="card" style="max-width: 640px">
    @csrf @method('PUT')
    <table class="table mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Tipo</th>
                @foreach (\App\Models\User::CANALES as $canal => $nombre)
                    <th class="text-center">{{ $nombre }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach (\App\Models\User::TIPOS as $tipo => $nombreTipo)
                <tr>
                    <td>{{ $nombreTipo }}</td>
                    @foreach (\App\Models\User::CANALES as $canal => $nombre)
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input" name="preferencias[{{ $tipo }}][{{ $canal }}]" value="1"
                                   aria-label="{{ $nombreTipo }}: {{ $nombre }}" @checked($usuario->quiere($tipo, $canal))>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="card-footer bg-white"><button class="btn btn-primary">Guardar preferencias</button></div>
</form>
@endsection
