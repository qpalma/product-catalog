<!DOCTYPE html>
<html>
<head>
    <title>Product Catalog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">

        <a class="navbar-brand" href="{{ route('products.index') }}">
            Product Catalog
        </a>

        <div class="navbar-nav me-auto">
            <a class="nav-link text-white" href="{{ route('products.index') }}">
                Products
            </a>

            @if(session('user_logged_in'))
                <a class="nav-link text-white" href="{{ route('categories.index') }}">
                    Categories
                </a>
            @endif
        </div>

        <div class="navbar-nav">

            @if(session('user_logged_in'))

                <span class="nav-link text-white">
                    {{ session('username') }}
                </span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0 p-0">
                    @csrf

                    <button
                        type="submit"
                        class="nav-link btn btn-link text-white p-0 border-0 align-baseline"
                        style="text-decoration: none;"
                    >
                        Logout
                    </button>
                </form>

            @else

                <a class="nav-link text-white" href="{{ route('login') }}">
                    Login
                </a>

            @endif

        </div>

    </div>
</nav>

@yield('content')

</body>
</html>
