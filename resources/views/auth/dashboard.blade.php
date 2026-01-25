<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>Bienvenido al Dashboard</h1>

    <p>Has iniciado sesión correctamente 🎉</p>

    <p>Usuario: {{ Auth::user()->nombre }} {{ Auth::user()->apellidos }}</p>
    <p>Rol: {{ Auth::user()->rol }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>
