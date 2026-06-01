@extends('layouts.app')

@section('content')
    <div class="container">

        <h2>Products</h2>

        <form method="GET" class="mb-3">
            <div class="row">

                <div class="col-md-4">
                    <select name="category_id" class="form-control">
                        <option value="">All Categories</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>
                </div>

            </div>
        </form>

        @auth
            <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
                Add Product
            </a>
        @endauth

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Price</th>
                <th>Date Added</th>
                <th>Category</th>

                @auth
                    <th>Actions</th>
                @endauth
            </tr>

            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->title }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->date_added }}</td>
                    <td>{{ $product->category->name }}</td>

                    @auth
                        <td>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    @endauth
                </tr>
            @endforeach

        </table>

    </div>
@endsection
