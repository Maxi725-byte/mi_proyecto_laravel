<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control</title>
</head>
<body>
    <h1>Bienvenido al Sistema de Entregas</h1>
    <nav>
        <ul>
            <li><a href="{{ route('users.index') }}">Usuarios (Activos/Inactivos)</a></li>
            <li><a href="{{ route('orders.index') }}">Gestión de Órdenes</a></li>
            <li><a href="{{ route('orders.archived') }}">Órdenes Archivadas (Logicamente eliminadas)</a></li>
            <li><a href="{{ route('home') }}">Ir al Buscador Público</a></li>
        </ul>
    </nav>
    <hr>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Cerrar Sesión</button>
    </form>
</body>
</html>