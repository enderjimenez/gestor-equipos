@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
    <div class="card form-card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Crear Usuario</h1>
                <p class="page-subtitle">Registra una nueva cuenta y asigna su rol de acceso</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="field">
                <label>Nombre completo</label>
                <input name="name" value="{{ old('name') }}" required>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Rol asignado</label>
                <select name="role" required>
                    @foreach ($roles as $r)
                        <option value="{{ $r }}" {{ old('role') === $r ? 'selected' : '' }}>
                            {{ ucfirst($r) }}
                        </option>
                    @endforeach
                </select>
                @error('role') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Contraseña (opcional)</label>
                <input type="password" name="password">
                <small>Si se deja vacía, se generará una contraseña aleatoria segura de 12 caracteres.</small>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-green">Crear usuario</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-gray">Cancelar</a>
            </div>
        </form>
    </div>
@endsection