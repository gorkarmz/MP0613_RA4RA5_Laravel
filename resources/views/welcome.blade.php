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
@endsection

@section('footer')
    @parent
@endsection
