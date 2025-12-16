@extends('layout')

@section('content')
    <h2>Perfil del Usuario: {{ $user->name }}</h2>
    <hr>

    <h3>Información de Cuenta</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID de Usuario</th>
            <td>{{ $user->id }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <th>Rol</th>
            <td>{{ $profile->role }}</td>
        </tr>
        <tr>
            <th>Ciudad</th>
            <td>{{ $profile->city }}</td>
        </tr>
        <tr>
            <th>Teléfono</th>
            <td>{{ $profile->phone }}</td>
        </tr>
        <tr>
            <th>Último Acceso</th>
            <td>{{ $profile->last_login }}</td>
        </tr>
    </table>

    <br>

@endsection