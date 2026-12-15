<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Notificaciones') · Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f5f6f8; }
        .campana-menu { width: 360px; max-width: 92vw; }
        .notif-item { white-space: normal; }
        .notif-item.no-leida { background: #eef4ff; }
        .notif-icono { width: 2rem; height: 2rem; flex: 0 0 2rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand bg-white border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('inicio') }}"><i class="bi bi-bell"></i> Notificaciones</a>
        @auth
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                @can('admin')
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.avisos.create') }}"><i class="bi bi-megaphone"></i><span class="d-none d-md-inline"> Enviar aviso</span></a></li>
                @endcan

                {{-- Campana: contador + últimas 5 (se actualiza por polling) --}}
                <li class="nav-item dropdown">
                    <a class="nav-link position-relative px-3" href="#" id="campana" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notificaciones">
                        <i class="bi bi-bell fs-5"></i>
                        @php $noLeidas = auth()->user()->unreadNotifications()->count(); @endphp
                        <span id="campana-contador" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" @if (! $noLeidas) hidden @endif>{{ $noLeidas > 99 ? '99+' : $noLeidas }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end campana-menu p-0 shadow">
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <strong>Notificaciones</strong>
                            <button type="button" class="btn btn-link btn-sm p-0" id="leer-todas">Marcar todas como leídas</button>
                        </div>
                        <div id="campana-lista">
                            @include('notificaciones._lista-campana', ['notificaciones' => auth()->user()->notifications()->limit(5)->get()])
                        </div>
                        <a class="dropdown-item text-center small py-2 border-top" href="{{ route('notificaciones.index') }}">Ver todas</a>
                    </div>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('notificaciones.index') }}"><i class="bi bi-inbox"></i> Mis notificaciones</a></li>
                        <li><a class="dropdown-item" href="{{ route('preferencias.edit') }}"><i class="bi bi-sliders"></i> Preferencias</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        @endauth
    </div>
</nav>

<main class="container pb-5">
    @if (session('ok'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('ok') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('contenido')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@auth
<script>
(() => {
    const INTERVALO = 15000; // ms entre consultas
    const contador = document.getElementById('campana-contador');
    const lista = document.getElementById('campana-lista');
    const token = document.querySelector('meta[name=csrf-token]').content;
    const tituloOriginal = document.title;

    function pintar(noLeidas, html) {
        contador.textContent = noLeidas > 99 ? '99+' : noLeidas;
        contador.hidden = noLeidas === 0;
        document.title = (noLeidas ? `(${noLeidas}) ` : '') + tituloOriginal;
        lista.innerHTML = html;
    }

    async function actualizar() {
        if (document.hidden) return; // no consultar con la pestaña en segundo plano
        try {
            const r = await fetch(@json(route('notificaciones.resumen')), { headers: { 'Accept': 'application/json' } });
            if (r.ok) {
                const datos = await r.json();
                pintar(datos.no_leidas, datos.html);
            }
        } catch (e) { /* sin conexión: se reintenta en el siguiente ciclo */ }
    }

    document.getElementById('leer-todas').addEventListener('click', async () => {
        await fetch(@json(route('notificaciones.leer-todas')), {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
        });
        actualizar();
    });

    document.getElementById('campana').addEventListener('show.bs.dropdown', actualizar);
    document.addEventListener('visibilitychange', actualizar);
    setInterval(actualizar, INTERVALO);
})();
</script>
@endauth
@stack('scripts')
</body>
</html>
