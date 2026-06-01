@extends('layouts.app')

@section('content')
    <div class="container">

        <h2>Edit Category</h2>

        <div class="card">
            <div class="card-body">

                <form method="POST" action="{{ route('categories.update', $category) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ $category->name }}"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>
        </div>

    </div>
@endsection
