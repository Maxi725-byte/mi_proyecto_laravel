<h1>Gestión de Usuarios</h1>
<a href="{{ route('dashboard') }}">Volver al Dashboard</a>

<h3>Crear Nuevo Usuario</h3>
<form action="{{ route('users.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nombre completo" required>
    <input type="email" name="email" placeholder="Correo" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    
    <select name="role">
        <option value="admin">Administrador</option>
        <option value="staff">Staff / Operador</option>
    </select>

    <input type="text" name="department" placeholder="Departamento (Ej: Logística)">
    <button type="submit">Guardar Usuario</button>
</form>

<hr>

<table border="1">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Rol</th>
            <th>Departamento</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->role }}</td>
            <td>{{ $user->department }}</td>
            <td>{{ $user->is_active ? 'Activo' : 'Inactivo' }}</td>
            <td>
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf @method('PUT')
                    <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                    <button type="submit">{{ $user->is_active ? 'Desactivar' : 'Activar' }}</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>