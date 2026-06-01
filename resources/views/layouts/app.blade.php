<!DOCTYPE html>
<html>
<head>
    <title>Product Catalog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

@include('layouts.navigation')

@yield('content')

{{ $slot ?? '' }}

</body>
</html>
