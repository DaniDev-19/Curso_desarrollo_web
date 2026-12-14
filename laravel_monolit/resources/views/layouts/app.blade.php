<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Productos')</title>
</head>
<body>
    <header>
        <h1><a href="{{ route('products.index') }}">Catálogo de productos</a></h1>
        <nav>
            <a href="{{ route('products.index') }}">Productos</a> |
            <a href="{{ route('products.create') }}">Crear producto</a>
        </nav>
    </header>
    <main>
        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</body>
</html>
