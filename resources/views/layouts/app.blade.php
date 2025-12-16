<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Aniview</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50">

    @include('layouts.navigation')

    <main class="pt-16 px-6 max-w-7xl mx-auto">
        @yield('content')
    </main>

</body>
</html>
