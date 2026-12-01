@extends('layouts.app')

@section('title', 'Crear jugadores')

@section('content')
    <h2>Crear jugadores</h2>

    <form class="form-card" action="{{ route('jugadores.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-field">
            <label for="cedula">cedula</label>
            <input class="form-input" id="cedula" name="cedula" type="text" required value="{{ old('cedula') }}">
            @error('cedula')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="nombre">nombre</label>
            <input class="form-input" id="nombre" name="nombre" type="text" required value="{{ old('nombre') }}">
            @error('nombre')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="posiscion">posiscion</label>
            <input class="form-input" id="posiscion" name="posiscion" type="text" required value="{{ old('posiscion') }}">
            @error('posiscion')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="fecha_nacimiento">fecha_nacimiento</label>
            <input class="form-input" id="fecha_nacimiento" name="fecha_nacimiento" type="date" required value="{{ old('fecha_nacimiento') }}">
            @error('fecha_nacimiento')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="imagen">imagen</label>
            <input class="form-input" id="imagen" name="imagen" type="file" accept="image/*" required>
            @error('imagen')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="equipo_id">equipo</label>
            <select class="form-select" id="equipo_id" name="equipo_id">
                <option value="">Seleccione un equipo</option>
                @isset($equipos)
                    @foreach ($equipos as $equipo)
                        <option value="{{ $equipo['id'] }}" @selected(old('equipo_id') == $equipo['id'])>
                            {{ $equipo['nombre'] }} - {{ $equipo['estadio'] }}
                        </option>
                    @endforeach
                @else
                    <option value="" disabled>No hay equipos enviados por el controlador</option>
                @endisset
            </select>
            @error('equipo_id')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('jugadores.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
