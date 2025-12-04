<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD Tareas - @yield('title')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
  <nav class="bg-blue-600 text-white p-4 shadow-lg">
    <div class="container mx-auto">
      <h1 class="text-2xl font-bold">Sistema de Tareas</h1>
    </div>
  </nav>

  <main class="container mx-auto mt-8 px-4">
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
      {{ session('success') }}
    </div>
    @endif

    @yield('content')
  </main>
</body>

</html>