@extends('layouts.master')

@section('title', 'Movies List')

@section('header')
    @parent
@endsection

@section('content')
    <h1 class="mt-4">Lista de Peliculas</h1>
    <ul>
        <li><a href="/filmout/oldFilms">Pelis antiguas</a></li>
        <li><a href="/filmout/newFilms">Pelis nuevas</a></li>
        <li><a href="/filmout/filmsByYear">Pelis año</a></li>
        <li><a href="/filmout/filmsByGenre">Pelis genero</a></li>
        <li><a href="/filmout/sortFilms">Pelis ordenadas por año (más nuevas a más antiguas)</a></li>
        <li><a href="/filmout/countFilms">Total de Peliculas</a></li>
    </ul>

    <hr>

    <h2 class="mt-4">Añadir Pelicula</h2>

    @if(session('error'))
        <div class="alert alert-danger mt-2">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('film') }}" method="POST" class="mt-3 col-md-6 px-0">
        @csrf

        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>

        <div class="form-group">
            <label for="year">Año</label>
            <input type="number" class="form-control" id="year" name="year" required>
        </div>

        <div class="form-group">
            <label for="genre">Genero</label>
            <input type="text" class="form-control" id="genre" name="genre" required>
        </div>

        <div class="form-group">
            <label for="country">Pais</label>
            <input type="text" class="form-control" id="country" name="country" required>
        </div>

        <div class="form-group">
            <label for="duration">Duración</label>
            <input type="number" class="form-control" id="duration" name="duration" required>
        </div>

        <div class="form-group">
            <label for="img_url">Imagen URL</label>
            <input type="text" class="form-control" id="img_url" name="img_url" required>
        </div>

        <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
@endsection

@section('footer')
    @parent
@endsection
