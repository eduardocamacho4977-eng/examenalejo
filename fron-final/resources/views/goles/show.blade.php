@extends('layouts.app')

@section('title', 'Detalle de gol')

@section('content')
    <h2>Detalle de gol</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $goles['id'] }}</p>
        <p class="detail-row"><strong>minuto:</strong> {{ $goles['minuto'] }}</p>
        <p class="detail-row"><strong>descripcion:</strong> {{ $goles['descripcion'] }}</p>
        <p class="detail-row"><strong>codigo:</strong> {{ $goles['codigo'] }}</p>
        <p class="detail-row"><strong>ID jugador:</strong> {{ $goles['jugador_id'] }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $goles['created_at'] ?? '-' }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $goles['updated_at'] ?? '-' }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('goles.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('goles.edit', $goles['id']) }}">Editar gol</a>
    </div>
@endsection
