
@extends('layouts.app')

@section('title', 'Detalle de equipos')

@section('content')
    <h2>Detalle de equipos</h2>

    <section class="detail-card">
        <p class="detail-row"><strong>ID:</strong> {{ $equipos['id'] }}</p>
        <p class="detail-row"><strong>nombre:</strong> {{ $equipos['nombre'] }}</p>
        <p class="detail-row"><strong>estadio:</strong> {{ $equipos['estadio'] }}</p>
        <p class="detail-row"><strong>ciudad:</strong> {{ $equipos['ciudad'] }}</p>
        <p class="detail-row"><strong>Creado:</strong> {{ $equipos['created_at'] }}</p>
        <p class="detail-row"><strong>Actualizado:</strong> {{ $equipos['updated_at'] }}</p>
    </section>

    <div class="detail-actions">
        <a class="button button-muted" href="{{ route('equipos.index') }}">Volver al listado</a>
        <a class="button button-primary" href="{{ route('equipos.edit', $equipos['id']) }}">Editar equipos</a>
    </div>
@endsection
