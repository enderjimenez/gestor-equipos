@csrf

@if ($errors->any())
    <div class="danger">
        <strong>Corrige los siguientes errores:</strong>
        <ul style="margin: 6px 0 0 18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="field">
    <label>Nombre del equipo</label>
    <input name="nombre" value="{{ old('nombre', $equipo->nombre ?? '') }}" placeholder="Ej. Portátil Dell Latitude" required>
</div>

<div class="field">
    <label>Código de inventario</label>
    <input name="codigo" value="{{ old('codigo', $equipo->codigo ?? '') }}" placeholder="Ej. EQ-10025" required>
</div>

<div class="field">
    <label>Serial</label>
    <input name="serial" value="{{ old('serial', $equipo->serial ?? '') }}" placeholder="Ej. SN-ABCD-1234" required>
</div>

<div class="field">
    <label>Ubicación (opcional)</label>
    <input name="ubicacion" value="{{ old('ubicacion', $equipo->ubicacion ?? '') }}" placeholder="Ej. Sala Sistemas 1">
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-green">Guardar</button>
    <a href="{{ route('equipos.index') }}" class="btn btn-gray">Cancelar</a>
</div>