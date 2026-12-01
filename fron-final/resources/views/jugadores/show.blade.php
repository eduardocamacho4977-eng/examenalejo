@extends('layouts.app')

@section('title', 'Detalle de jugadores')

@section('content')
    <h2>Detalle de jugadores</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $jugador['id'] }}</p>
        <p class="detail-row"><strong>cedula:</strong> {{ $jugador['cedula'] }}</p>
        <p class="detail-row"><strong>nombre:</strong> {{ $jugador['nombre'] }}</p>
        <p class="detail-row"><strong>posiscion:</strong> {{ $jugador['posiscion'] }}</p>
        <p class="detail-row"><strong>fecha_nacimiento:</strong> {{ $jugador['fecha_nacimiento'] }}</p>
        <p class="detail-row"><strong>imagen:</strong>
            @if (!empty($jugador['imagen_url']))
                <img src="{{ $jugador['imagen_url'] }}" alt="Imagen de {{ $jugador['cedula'] }} {{ $jugador['nombre'] }}" width="160">
            @else
                Sin imagen
            @endif
        </p>
        <p class="detail-row"><strong>ID del equipo:</strong> {{ $jugador['equipo_id'] ?? '-' }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $jugador['created_at'] ?? '-' }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $jugador['updated_at'] ?? '-' }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('jugadores.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('jugadores.edit', $jugador['id']) }}">Editar jugadores</a>
    </div>
@endsection
