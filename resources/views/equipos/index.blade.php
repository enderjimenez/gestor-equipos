@extends('layouts.app')

@section('title', 'Equipos')

@section('content')
    <div class="card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Inventario de Equipos</h1>
                <p class="page-subtitle">Consulta y gestión de equipos tecnológicos registrados</p>
            </div>
            <span class="badge badge-{{ auth()->user()->role }}">
                Perfil: {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>

        <div class="toolbar">
            <div>
                @can('create', App\Models\Equipo::class)
                    <a href="{{ route('equipos.create') }}" class="btn btn-green">+ Nuevo equipo</a>
                @endcan
            </div>

            <form method="GET" action="{{ route('equipos.index') }}" class="filter-form">
                <input name="q" value="{{ $q }}" placeholder="Buscar por nombre o código...">
                <button type="submit" class="btn">Buscar</button>
                @if ($q !== '')
                    <a href="{{ route('equipos.index') }}" class="btn btn-gray">Limpiar</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Serial</th>
                        <th>Ubicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipos as $e)
                        <tr>
                            <td>#{{ $e->id }}</td>
                            <td><strong>{{ $e->nombre }}</strong></td>
                            <td><code>{{ $e->codigo }}</code></td>
                            <td>{{ $e->serial }}</td>
                            <td>
                                @if ($e->ubicacion)
                                    {{ $e->ubicacion }}
                                @else
                                    <span class="muted-tag">Sin asignar</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    @can('update', $e)
                                        <a href="{{ route('equipos.edit', $e) }}" class="btn btn-soft btn-sm">Editar</a>
                                    @endcan

                                    @can('delete', $e)
                                        <form method="POST" action="{{ route('equipos.destroy', $e) }}" style="margin:0;" onsubmit="return confirm('¿Eliminar este equipo?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-red btn-sm">Eliminar</button>
                                        </form>
                                    @endcan

                                    @cannot('update', $e)
                                        <span class="muted-tag">Solo lectura</span>
                                    @endcannot
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 20px; color: var(--muted);">
                                No se encontraron equipos con los criterios actuales.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $equipos->links() }}
        </div>
    </div>
@endsection