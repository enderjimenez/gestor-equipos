@extends('layouts.app')

@section('title', 'Editar Equipo')

@section('content')
    <div class="card form-card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Editar Equipo</h1>
                <p class="page-subtitle">Actualiza la información de <strong>{{ $equipo->nombre }}</strong></p>
            </div>
        </div>

        <form method="POST" action="{{ route('equipos.update', $equipo) }}">
            @method('PUT')
            @include('equipos._form')
        </form>
    </div>
@endsection