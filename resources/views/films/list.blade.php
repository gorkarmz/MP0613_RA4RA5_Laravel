@extends('layouts.master')

@section('title', $title)

@section('header')
    @parent
@endsection

@section('content')
    <h1 class="h3 mb-3">{{$title}}</h1>

    @if(empty($films))
        <div class="alert alert-danger">No se ha encontrado ninguna película</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="thead-light">
                    <tr>
                        @foreach($films as $film)
                            @foreach(array_keys($film) as $key)
                                <th>{{$key}}</th>
                            @endforeach
                            @break
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($films as $film)
                    <tr>
                        <td>{{$film['name']}}</td>
                        <td>{{$film['year']}}</td>
                        <td>{{$film['genre']}}</td>
                        <td>{{$film['country']}}</td>
                        <td>{{$film['duration']}}</td>
                        <td><img src="{{$film['img_url']}}" alt="{{$film['name']}}" style="width: 100px; height: 120px; object-fit: cover;" /></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <a href="{{ url('/') }}" class="btn btn-secondary btn-sm mt-3">Volver al inicio</a>
@endsection

@section('footer')
    @parent
@endsection
