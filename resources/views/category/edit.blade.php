@extends('layout.layout')


@section('content')
    <h5>Edit Category

    </h5>
    <div class="container col-md-6">
        <form action="{{ route('categories.update', $Category['id']) }}" method="POST">
            @csrf
            @method('PUT')
            {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}" /> --}}
            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" value="{{ $Category['title'] }}" class="form-control" name="title" id="title">
            </div>
            <div class="form-group">
                <label for="description">Description *</label>
                <input type="text" value="{{ $Category['description'] }}" class="form-control" name="description"
                    id="description">
            </div>
            <button type="submit" class="btn btn-dark btn-sm my-2 d-block mx-auto">Add Now</button>
        </form>
    </div>
@endsection
