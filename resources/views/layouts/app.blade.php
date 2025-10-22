<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ config('app.name', 'Digmarket') }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-white text-gray-800">
  <header class="shadow">
    <div class="container mx-auto flex items-center justify-between p-4">
      <a href="/" class="flex items-center gap-3">
        <div class="w-10 h-10 bg-primary rounded text-white flex items-center justify-center font-bold">D</div>
        <span class="font-semibold text-lg">Digmarket</span>
      </a>
      <nav class="space-x-4">
        <a href="#" class="text-sm">Categories</a>
        <a href="#" class="text-sm">Deals</a>
        <a href="/cart" class="text-sm">Cart</a>
      </nav>
    </div>
  </header>

  <main class="container mx-auto p-6">
    @yield('content')
  </main>

  <footer class="border-t mt-12 p-6 text-center text-sm text-gray-600">
    © {{ date('Y') }} Digmarket. Built with Laravel.
  </footer>
</body>
</html>
