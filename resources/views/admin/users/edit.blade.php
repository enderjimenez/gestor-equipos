@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
    <div class="card form-card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Editar Usuario</h1>
                <p class="page-subtitle">Actualiza los datos o el rol de <strong>{{ $user->name }}</strong></p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label>Nombre completo</label>
                <input name="name" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Rol asignado</label>
                <select name="role" required>
                    @foreach ($roles as $r)
                        <option value="{{ $r }}" {{ old('role', $user->role) === $r ? 'selected' : '' }}>
                            {{ ucfirst($r) }}
                        </option>
                    @endforeach
                </select>
                @error('role') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Nueva contraseña (opcional)</label>
                <input type="password" name="password">
                <small>Déjala en blanco para conservar la contraseña actual.</small>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Actualizar usuario</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-gray">Cancelar</a>
            </div>
        </form>
    </div>
@endsection