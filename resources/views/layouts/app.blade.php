<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestor de Equipos')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --bg: #f1f5f9;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --success: #16a34a;
            --success-hover: #15803d;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: system-ui, -apple-system, sans-serif;
            line-height: 1.5;
        }

        /* Barra superior */
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .topbar-inner {
            max-width: 1040px;
            margin: 0 auto;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--primary);
            display: inline-block;
        }

        .nav-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav-link {
            text-decoration: none;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.92rem;
            padding: 6px 12px;
            border-radius: 6px;
            transition: all 0.15s ease;
        }

        .nav-link:hover {
            background: #f8fafc;
            color: var(--text);
        }

        .nav-link.active {
            background: #eff6ff;
            color: var(--primary);
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 0.9rem;
        }

        /* Contenedor principal */
        .container {
            max-width: 1040px;
            margin: 28px auto;
            padding: 0 20px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px 24px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        }

        .form-card {
            max-width: 560px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .page-title {
            margin: 0;
            font-size: 1.45rem;
            font-weight: 700;
            color: #0f172a;
        }

        .page-subtitle {
            margin: 2px 0 0;
            font-size: 0.9rem;
            color: var(--muted);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
            padding: 12px 14px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Badges de roles */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-admin { background: #fef3c7; color: #92400e; }
        .badge-tecnico { background: #dbeafe; color: #1e40af; }
        .badge-consulta { background: #e2e8f0; color: #334155; }

        /* Alertas */
        .flash {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 11px 15px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 11px 15px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.92rem;
        }

        /* Tablas */
        .table-wrap {
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        th, td {
            padding: 11px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            background: #f8fafc;
            color: var(--muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }

        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        /* Botones */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 13px;
            background: var(--primary);
            color: #fff;
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.87rem;
            font-weight: 600;
            transition: background 0.15s ease;
        }

        .btn:hover { background: var(--primary-hover); }
        .btn-green { background: var(--success); }
        .btn-green:hover { background: var(--success-hover); }
        .btn-red { background: var(--danger); }
        .btn-red:hover { background: var(--danger-hover); }
        .btn-gray { background: #e2e8f0; color: #334155; }
        .btn-gray:hover { background: #cbd5e1; }
        .btn-soft { background: #eff6ff; color: var(--primary); border-color: #bfdbfe; }
        .btn-soft:hover { background: #dbeafe; }
        .btn-sm { padding: 5px 10px; font-size: 0.82rem; }

        /* Formularios */
        input, select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.92rem;
            background: #fff;
            color: var(--text);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .field { margin-bottom: 14px; }
        .field label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 5px; color: #334155; }
        .field input, .field select { width: 100%; }
        .field small { display: block; margin-top: 4px; color: var(--muted); font-size: 0.82rem; }
        .field-error { color: var(--danger); font-size: 0.84rem; margin-top: 4px; }
        .muted-tag { color: var(--muted); font-size: 0.84rem; font-style: italic; }
        .form-actions { display: flex; gap: 8px; margin-top: 18px; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="nav-group">
                <a href="{{ route('equipos.index') }}" class="brand">
                    <span class="brand-dot"></span>
                    Gestor Equipos
                </a>

                @auth
                    <a href="{{ route('equipos.index') }}"
                       class="nav-link {{ request()->routeIs('equipos.*') ? 'active' : '' }}">
                        Equipos
                    </a>

                    @can('manage-users')
                        <a href="{{ route('admin.users.index') }}"
                           class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            Usuarios
                        </a>
                    @endcan
                @endauth
            </div>

            <div class="user-box">
                @auth
                    <span>Hola, <strong>{{ auth()->user()->name }}</strong></span>
                    <span class="badge badge-{{ auth()->user()->role }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>

                    <a href="{{ route('profile.edit') }}"
                       class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        Perfil
                    </a>

                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-gray btn-sm">Salir</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="nav-link">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-sm">Registrarse</a>
                @endguest
            </div>
        </div>
    </header>

    <div class="container">
        @if (session('ok'))
            <div class="flash">{{ session('ok') }}</div>
        @endif

        @if (session('error'))
            <div class="danger">{{ session('error') }}</div>
        @endif

        @isset($header)
            <div style="margin-bottom: 16px;">{{ $header }}</div>
        @endisset

        <main>
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </main>
    </div>
</body>
</html>