@extends('layouts.master')

@section('title', $title)

@section('header')
    @parent
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="h3">{{$title}}</h1>
            <p class="lead mb-3">Total: {{$total}}</p>
            <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">Volver al inicio</a>
        </div>
    </div>
@endsection

@section('footer')
    @parent
@endsection
