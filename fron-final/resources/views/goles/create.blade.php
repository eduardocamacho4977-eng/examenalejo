@extends('layouts.app')

@section('title', 'Crear gol')

@section('content')
    <h2>Crear gol</h2>

    <form class="form-card" action="{{ route('goles.store') }}" method="POST">
        @csrf

        <div class="form-field">
            <label for="minuto">minuto</label>
            <input class="form-input" id="minuto" name="minuto" type="number" min="0" required value="{{ old('minuto') }}">
            @error('minuto')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
            <label for="descripcion">descripcion</label>
            <input class="form-input" id="descripcion" name="descripcion" type="text" required value="{{ old('descripcion') }}">
            @error('descripcion')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-field">
            <label for="codigo">codigo</label>
            <input class="form-input" id="codigo" name="codigo" type="text" required value="{{ old('codigo') }}">
            @error('codigo')<div class="field-error">{{ $message }}</div>@enderror
        </div>

       
        <div class="form-field">
            <label for="jugador_id">jugador</label>
            <select class="form-select" id="jugador_id" name="jugador_id">
                <option value="">Seleccione un jugador</option>
                @forelse ($jugadores as $jugador)
                    <option value="{{ $jugador['id'] }}" @selected(old('jugador_id') == $jugador['id'])>
                        {{ $jugador['cedula'] }} {{ $jugador['nombre'] }}
                    </option>
                @empty
                    <option value="" disabled>No hay jugadores registrados</option>
                @endforelse
            </select>
            @error('jugador_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('goles.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
