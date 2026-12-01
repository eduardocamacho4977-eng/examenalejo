@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <section class="home-intro">
        <h1>Panel de gestión del partido</h1>
        <p>Administra desde un solo lugar los equipos, jugadores y goles.</p>
    </section>

    <section class="home-grid" aria-label="Secciones del sistema">
        <article class="home-card">
            <h2>equipos</h2>
            <p>Consulta y administra los equipos registrados.</p>
            <a class="button button-primary" href="{{ route('equipos.index') }}">Ver equipos</a>
        </article>
        <article class="home-card">
            <h2>jugadores</h2>
            <p>Consulta los jugadores y sus datos registrados.</p>
            <a class="button button-primary" href="{{ route('jugadores.index') }}">Ver jugadores</a>
        </article>
        <article class="home-card">
            <h2>goles</h2>
            <p>Consulta y administra las goles de los jugadores.</p>
            <a class="button button-primary" href="{{ route('goles.index') }}">Ver goles</a>
        </article>
    </section>
@endsection