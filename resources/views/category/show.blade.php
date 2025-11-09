@extends('layout.layout')


@section('content')
    <div class="text-center">
        <h5 class="fw-bold">{{ $Category['title'] }}</h5>
        <p>{{ $Category['description'] }}</p>
    </div>

    <div class="container">
        <div class="row">
            @foreach ($Category['products'] as $prd)
                <div class="col-md-4">
                    <div class="card shadow p-3">
                        <h2>ID :{{ $prd['id'] }}</h2>
                        <h2>Title :{{ $prd['title'] }}</h2>
                        <h2>Price :{{ $prd['price'] }}</h2>
                        <h2>{{ $prd['category_id'] }}</h2>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
