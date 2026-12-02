@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
    <div class="card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Administración de Usuarios</h1>
                <p class="page-subtitle">Gestión de cuentas, credenciales y asignación de roles</p>
            </div>
            <span class="badge badge-admin">Zona Administrativa</span>
        </div>

        <div class="toolbar">
            <a href="{{ route('admin.users.create') }}" class="btn btn-green">+ Nuevo usuario</a>

            <form method="GET" action="{{ route('admin.users.index') }}" class="filter-form">
                <input name="q" value="{{ $q }}" placeholder="Buscar por nombre o email...">
                <select name="role">
                    <option value="">Rol (todos)</option>
                    @foreach (['admin', 'tecnico', 'consulta'] as $r)
                        <option value="{{ $r }}" {{ $role === $r ? 'selected' : '' }}>
                            {{ ucfirst($r) }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn">Aplicar</button>
                @if ($q !== '' || $role !== '')
                    <a href="{{ route('admin.users.index') }}" class="btn btn-gray">Limpiar</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td><strong>{{ $u->name }}</strong></td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <span class="badge badge-{{ $u->role }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-soft btn-sm">Editar</a>

                                    @if (auth()->id() !== $u->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="margin:0;" onsubmit="return confirm('¿Eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-red btn-sm">Eliminar</button>
                                        </form>
                                    @else
                                        <span class="muted-tag">Sesión actual</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding: 20px; color: var(--muted);">
                                No hay usuarios que coincidan con el filtro.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $users->links() }}
        </div>
    </div>
@endsection