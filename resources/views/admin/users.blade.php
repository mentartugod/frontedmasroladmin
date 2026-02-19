@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h2>Panel de Usuarios</h2>

    <form method="GET" action="{{ route('admin.users') }}" class="mb-3">
        <input type="text" name="name" placeholder="Buscar por nombre">
        <input type="text" name="email" placeholder="Buscar por email">
        <button type="submit">Buscar</button>
    </form>

    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Acciones</th> {{-- 👈 NUEVA COLUMNA --}}
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user['id'] }}</td>
                    <td>{{ $user['name'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td>{{ $user['role'] }}</td>
                    <td>
    @if($user['role'] !== 'admin')
        <form action="{{ route('admin.users.delete', $user['id']) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit"
                onclick="return confirm('¿Seguro que deseas eliminar este usuario?')">
                Eliminar
            </button>
        </form>
    @else
        <span class="text-muted">Protegido</span>
    @endif
</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
