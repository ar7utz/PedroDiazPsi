<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Painel do site')</title>
  @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen">
  @yield('body')
  @stack('scripts')
</body>
</html>