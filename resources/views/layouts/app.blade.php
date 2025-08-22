<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECO HOTEL</title>
    <!-- Vite carga nuestros assets (JS y CSS) -->
    @vite('resources/js/app.js')
    @vite(['resources/js/app.js', 'resources/css/login.css'])
</head>
<body>
    <!-- Aquí se inyectará el contenido de cada vista -->
    @yield('content')
</body>
</html>
