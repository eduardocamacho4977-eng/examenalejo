@extends('layouts.app')

@section('title', 'jugadores')

@section('content')
    <div class="page-heading">
        <div>
            <h2>jugadores</h2>
            <p>Listado de jugadores registrados.</p>
        </div>
        <a class="button button-primary" href="{{ route('jugadores.create') }}">+ Crear jugador</a>
    </div>

    <div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>cedula</th>
                <th>nombre</th>
                <th>posiscion</th>
                <th>fecha_nacimiento</th>
                <th>imagen</th>
                <th>ID del equipo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jugadores as $jugador)
                <tr>
                    <td>{{ $jugador['id'] }}</td>
                    <td>{{ $jugador['cedula'] }}</td>
                    <td>{{ $jugador['nombre'] }}</td>
                    <td>{{ $jugador['posiscion'] }}</td>
                    <td>{{ $jugador['fecha_nacimiento'] }}</td>
                    <td>
                        @if (!empty($jugador['imagen_url']))
                            <img src="{{ $jugador['imagen_url'] }}" alt="Imagen de {{ $jugador['cedula'] }} {{ $jugador['nombre'] }}" width="80">
                        @else
                            Sin imagen
                        @endif
                    </td>
                    <td>{{ $jugador['equipo_id'] ?? '-' }}</td>
                    <td class="actions">
                        <a class="button button-secondary" href="{{ route('jugadores.show', $jugador['id']) }}">Ver</a>
                        <a class="button button-primary" href="{{ route('jugadores.edit', $jugador['id']) }}">Editar</a>
                        <form class="inline-form" action="{{ route('jugadores.destroy', $jugador['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="button button-danger" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">No hay jugadores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection
