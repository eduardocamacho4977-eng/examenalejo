
@extends('layouts.app')

@section('title', 'equipos')

@section('content')
    <div class="page-heading">
        <div>
            <h2>equipos</h2>
            <p>Listado de equipos registrados.</p>
        </div>
        <a class="button button-primary" href="{{ route('equipos.create') }}">+ Crear equipo</a>
    </div>

    <div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>nombre</th>
                <th>estadio</th>
                <th>ciudad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipos as $equipo)
                <tr>
                    <td>{{ $equipo['id'] }}</td>
                    <td>{{ $equipo['nombre'] }}</td>
                    <td>{{ $equipo['estadio'] }}</td>
                    <td>{{ $equipo['ciudad'] }}</td>

                    <td class="actions">
                        <a class="button button-secondary" href="{{ route('equipos.show', $equipo['id']) }}">Ver</a>
                        <a class="button button-primary" href="{{ route('equipos.edit', $equipo['id']) }}">Editar</a>
                        <form class="inline-form" action="{{ route('equipos.destroy', $equipo['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="button button-danger" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay equipos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection

