
@extends('layouts.app')

@section('title', 'Crear equipo')

@section('content')
    <h2>Crear equipo</h2>

    <form class="form-card" action="{{ route('equipos.store') }}" method="POST">
        @csrf

        <div class="form-field">
            <label for="nombre">nombre</label>
            <input class="form-input" id="nombre" name="nombre" type="text" value="{{ old('nombre') }}">
            @error('nombre')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="estadio">estadio</label>
            <input class="form-input" id="estadio" name="estadio" type="text" value="{{ old('estadio') }}">
            @error('estadio')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="ciudad">ciudad</label>
            <input class="form-input" id="ciudad" name="ciudad" type="text" value="{{ old('ciudad') }}">
            @error('ciudad')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">Guardar</button>
            <a class="button button-muted" href="{{ route('equipos.index') }}">Cancelar</a>
        </div>
    </form>
@endsection

