@extends('layouts.app')

@section('title', 'goles')

@section('content')
    <div class="page-heading">
        <div>
            <h2>goles</h2>
            <p>Listado de goles registradas.</p>
        </div>
        <a class="button button-primary" href="{{ route('goles.create') }}">+ Crear gol</a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>minuto</th>
                    <th>descripcion</th>
                    <th>codigo</th>
                    <th>ID jugador</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($goles as $gol)
                    <tr>
                        <td>{{ $gol['id'] }}</td>
                        <td>{{ $gol['minuto'] }}</td>
                        <td>{{ $gol['descripcion'] }}</td>
                        <td>{{ $gol['codigo'] }}</td>
                        <td>{{ $gol['jugador_id'] ?? '-' }}</td>
                        <td class="actions">
                            <a class="button button-secondary" href="{{ route('goles.show', $gol['id']) }}">Ver</a>
                            <a class="button button-primary" href="{{ route('goles.edit', $gol['id']) }}">Editar</a>
                            <form class="inline-form" action="{{ route('goles.destroy', $gol['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit" onclick="return confirm('Eliminar esta gol?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No hay goles registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
