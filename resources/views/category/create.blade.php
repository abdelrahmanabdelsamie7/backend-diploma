@extends('layout.layout')


@section('content')
    <h5>Add Category
    </h5>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="container col-md-6">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf {{-- _token  }}
            {{-- <input type="hidden" name="_token" value="{{ csrf_token() }}" /> --}}
            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" class="form-control" name="title" class="isinvalid" id="title">
            </div>
            <div class="form-group">
                <label for="description">Description *</label>
                <input type="text" class="form-control" name="description" id="description">
            </div>
            <button type="submit" class="btn btn-dark btn-sm my-2 d-block mx-auto">Add Now</button>
        </form>
    </div>
@endsection
