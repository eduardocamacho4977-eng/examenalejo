@extends('layouts.app')

@section('title', 'Editar gol')

@section('content')
    <h2>Editar gol</h2>

    <form class="form-card" action="{{ route('goles.update', $goles['id']) }}" method="POST">
        @csrf
        @method('PUT')

        @foreach (['minuto' => 'minuto', 'descripcion' => 'descripcion', 'codigo' => 'codigo'] as $field => $label)
            <div class="form-field">
                <label for="{{ $field }}">{{ $label }}</label>
                <input class="form-input" id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'minuto' ? 'number' : 'text' }}" @if ($field === 'minuto') min="0" @endif required value="{{ old($field, $goles[$field]) }}">
                @error($field)<div class="field-error">{{ $message }}</div>@enderror
            </div>
        @endforeach

        <div class="form-field">
            <label for="jugador_id">jugador</label>
            <select class="form-select" id="jugador_id" name="jugador_id">
                <option value="">Seleccione un jugador</option>
                @foreach ($jugadores as $jugador)
                    <option value="{{ $jugador['id'] }}" @selected(old('jugador_id', $goles['jugador_id']) == $jugador['id'])>
                        {{ $jugador['cedula'] }} {{ $jugador['nombre'] }}
                    </option>
                @endforeach
            </select>
            @error('jugador_id')<div class="field-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('goles.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
