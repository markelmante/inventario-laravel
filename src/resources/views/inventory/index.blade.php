@extends('layout')

@section('content')
    <h2>Almacén por Categorías</h2>
    <a href="{{ route('categories.create') }}">Crear Nueva Categoría</a>
    <br>
    <a href="{{ route('products.create') }}">Crear Nuevo Producto</a>

    <hr>

    @forelse ($categorias as $categoria)

        <h3>{{ $categoria->name }}</h3>


        <a href="{{ route('categories.edit', $categoria) }}">Editar Categoría</a>


        <form action="{{ route('categories.destroy', $categoria) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit"
                onclick="return confirm('¡ADVERTENCIA! ¿Desea eliminar la categoría [{{ $categoria->name }}] y sus productos?')">
                Borrar Categoría
            </button>
        </form>

        <p><strong>Descripción:</strong> {{ $categoria->description }}</p>


        @if ($categoria->productos->count() > 0)
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>ID Producto</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categoria->productos as $producto)
                        <tr>
                            <td>{{ $producto->id }}</td>
                            <td>{{ $producto->name }}</td>
                            <td>{{ $producto->price }}</td>
                            <td>{{ $producto->stock }}</td>
                            <td>
                                <a href="{{ route('products.edit', $producto) }}">Editar</a>

                                <form action="{{ route('products.destroy', $producto) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('¿Borrar producto {{ $producto->name }}?')">
                                        Borrar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No hay productos en esta categoría.</p>
        @endif

        <hr>
    @empty
        <p>No hay categorías registradas. Por favor, <a href="{{ route('categories.create') }}">cree una nueva</a>.</p>
    @endforelse
@endsection