<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">

        <a class="navbar-brand" href="{{ route('products.index') }}">
            Product Catalog
        </a>

        <div class="navbar-nav me-auto">

            @auth
                <a class="nav-link text-white" href="{{ route('categories.index') }}">
                    Categories
                </a>
            @endauth
        </div>

        <div class="navbar-nav">
            @auth
                <span class="nav-link text-white">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf

                    <button type="submit" class="nav-link btn btn-link text-white p-0 border-0">
                        Logout
                    </button>
                </form>
            @else
                <a class="nav-link text-white" href="{{ route('login') }}">
                    Login
                </a>

                <a class="nav-link text-white" href="{{ route('register') }}">
                    Register
                </a>
            @endauth
        </div>

    </div>
</nav>
