@extends('layout')

@section('content')
    <h2>Crear Proveedor</h2>

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

        <label for="name">Nombre:</label><br>
        <input type="text" name="name" id="name" required><br><br>

        <label for="contact_person">Persona de Contacto:</label><br>
        <input type="text" name="contact_person" id="contact_person"><br><br>

        <label for="phone">Teléfono:</label><br>
        <input type="text" name="phone" id="phone"><br><br>

        <label for="email">Email:</label><br>
        <input type="email" name="email" id="email" required><br><br>

        <button type="submit">Guardar Proveedor</button>
    </form>

    <br>
    <a href="{{ route('suppliers.index') }}">Volver al listado</a>
@endsection