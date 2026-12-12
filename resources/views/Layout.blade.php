<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <a href="#inicio" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-paper focus:p-4">Ir para o conteúdo</a>
  @include('Public.Header')
  <main id="inicio" tabindex="-1">
    @yield('content')
  </main>
  @include('Public.Footer')
</body>
</html>