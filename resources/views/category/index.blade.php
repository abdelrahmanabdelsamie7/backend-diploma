@extends('layout.layout')

@section('content')
    <h1>List Categories ({{ $count }})
        <a href="{{ route('categories.create') }}" class="fs-6">Add Category</a>

    </h1>

    @if (Session()->has('success'))
        <div class="alert alert-success">
            {{ Session()->get('success') }}
        </div>
    @endif

    {{-- <ol>
        @foreach ($result as $item)
            <li>{{ $item['title'] }}</li>
        @endforeach
    </ol> --}}


    <table class="table table-dark">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Desc</th>
                <th colspan="3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($result as $item)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $item['title'] }}</td>
                    <td>{{ $item['description'] }}</td>

                    <td><a href="{{ route('categories.show', $item['id']) }}">show</a></td>

                    <td><a href="{{ route('categories.edit', $item['id']) }}">Edit</a></td>

                    <td>
                        <form method="POST" action="{{ route('categories.delete', $item['id']) }}">
                            @csrf
                            @method('DELETE')
                            {{-- return fire yes | .... no false  --}}
                            <button onclick="return confirm('Are U Want to delete this category ?')"
                                class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $result->links('pagination::simple-bootstrap-5') }}
@endsection
