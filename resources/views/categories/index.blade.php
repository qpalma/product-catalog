@extends('layouts.app')

@section('content')
    <div class="container">

        <h2>Categories</h2>

        <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
            Add Category
        </a>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>

            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>

                    <td>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger"
                                onclick="return confirm('Warning! Deleting this category will also delete all products assigned to it. Continue?')"
                            >
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

    </div>
@endsection
