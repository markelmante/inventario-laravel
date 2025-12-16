@extends('layout')

@section('content')
<h2>Editar Proveedor</h2>

<form action="{{ route('suppliers.update', $supplier) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Nombre:</label><br>
    <input type="text" name="name" value="{{ $supplier->name }}" required><br><br>

    <label for="contact_person">Persona de Contacto:</label><br>
    <input type="text" name="contact_person" value="{{ $supplier->contact_person }}"><br><br>

    <label for="phone">Teléfono:</label><br>
    <input type="text" name="phone" value="{{ $supplier->phone }}"><br><br>

    <label for="email">Email:</label><br>
    <input type="email" name="email" value="{{ $supplier->email }}" required><br><br>

    <label for="productos">Asignar Productos (Control + Click):</label><br>
    <select name="productos[]" id="productos" multiple style="height: 100px;">
        @foreach($allProducts as $product)
        <option value="{{ $product->id }}" {{ $supplier->productos->contains($product->id) ? 'selected' : '' }}>
            {{ $product->name }}
        </option>
        @endforeach
    </select>
    <br><br>

    <button type="submit">Actualizar Proveedor</button>
</form>

<br>
<a href="{{ route('suppliers.index') }}">Volver al listado</a>
@endsection