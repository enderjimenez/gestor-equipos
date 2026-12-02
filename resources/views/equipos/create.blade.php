@extends('layouts.app')

@section('title', 'Nuevo Equipo')

@section('content')
    <div class="card form-card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Registrar Equipo</h1>
                <p class="page-subtitle">Ingresa los datos del nuevo equipo al inventario</p>
            </div>
        </div>

        <form method="POST" action="{{ route('equipos.store') }}">
            @include('equipos._form')
        </form>
    </div>
@endsection