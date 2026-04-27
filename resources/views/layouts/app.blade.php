<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Solicitudes de Insumos</title>
    <style>
        :root {
            --bg: #f3f4f6;
            --panel: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --line: #e5e7eb;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #dc2626;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Inter, Arial, sans-serif; background: var(--bg); color: var(--text); }
        .topbar { background: var(--panel); border-bottom: 1px solid var(--line); }
        .topbar-inner { max-width: 1080px; margin: 0 auto; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .brand { font-weight: 700; color: var(--text); text-decoration: none; }
        .menu { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .container { max-width: 1080px; margin: 20px auto; padding: 0 20px; }
        .card { background: var(--panel); border: 1px solid var(--line); border-radius: 10px; padding: 18px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; gap: 10px; }
        h1 { margin: 0; font-size: 1.4rem; }
        .btn { display: inline-block; padding: 8px 12px; border-radius: 8px; text-decoration: none; border: 1px solid #d1d5db; background: #f9fafb; color: #111827; cursor: pointer; font-size: 14px; }
        .btn:hover { background: #f3f4f6; }
        .btn-primary { background: var(--primary); color: #fff; border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-danger { background: var(--danger); color: #fff; border-color: var(--danger); }
        .btn-link { border: none; background: transparent; color: #111827; padding: 0; cursor: pointer; font-size: 14px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border-bottom: 1px solid var(--line); padding: 10px 8px; text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: .03em; }
        .alert { padding: 10px 12px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
        .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px; }
        .field label { color: var(--muted); font-size: 14px; }
        input, select, textarea { padding: 9px 10px; border: 1px solid #d1d5db; border-radius: 8px; background: #fff; }
        .detail-row { border: 1px solid var(--line); padding: 12px; margin-bottom: 10px; border-radius: 10px; background: #fafafa; }
        .meta { color: var(--muted); font-size: 14px; }
        @media (max-width: 768px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('solicitudes-insumos.index') }}" class="brand">Solicitudes de Insumos</a>
            <div class="menu">
                @auth
                    <a href="{{ route('solicitudes-insumos.index') }}" class="btn">Listado</a>
                    <a href="{{ route('solicitudes-insumos.create') }}" class="btn btn-primary">Crear</a>
                    <span class="meta">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-link">Cerrar sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
