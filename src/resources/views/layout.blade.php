<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Laravel</title>
</head>

<body>
    <header>
        <h1>Gestión de Inventario</h1>
        <nav>
            <ul>
                @if($currentUser)
                    <li><a href="{{ route('user.profile.show', $currentUser->id) }}">{{ $currentUser->name }}</a></li>
                @endif
                <li><a href="{{ route('categories.index') }}">Gestionar Categorías</a></li>
                <li><a href="{{ route('products.index') }}">Gestionar Productos</a></li>
                <li><a href="{{ route('inventory.index') }}">Gestionar Inventario</a></li>
                <li><a href="{{ route('suppliers.index') }}">Gestionar Proveedores</a></li>
            </ul>
        </nav>
        <hr>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>Proyecto CRUD Laravel Sin Estilos</p>
    </footer>
</body>

</html>