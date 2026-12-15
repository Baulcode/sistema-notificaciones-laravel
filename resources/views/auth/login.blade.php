@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3 text-center"><i class="bi bi-bell"></i> Iniciar sesión</h1>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="recordar" id="recordar" value="1" class="form-check-input">
                        <label for="recordar" class="form-check-label">Recordarme</label>
                    </div>
                    <button class="btn btn-primary w-100">Entrar</button>
                </form>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body small">
                <strong>Usuarios de prueba</strong> (contraseña: <code>password</code>)
                <ul class="mb-0 mt-1">
                    <li><code>admin@example.com</code> — administrador</li>
                    <li><code>ana@example.com</code></li>
                    <li><code>luis@example.com</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
