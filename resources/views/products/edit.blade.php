@extends('layouts.app')

@section('content')
    <div class="container">

        <h2>Edit Product</h2>

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('products.update', $product) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ $product->title }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" required>{{ $product->description }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input
                            type="number"
                            step="0.01"
                            name="price"
                            class="form-control"
                            value="{{ $product->price }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date Added</label>
                        <input
                            type="date"
                            name="date_added"
                            class="form-control"
                            value="{{ $product->date_added }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select name="category_id" class="form-control" required>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>
        </div>

    </div>
@endsection
