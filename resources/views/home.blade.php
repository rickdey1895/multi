@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
  <aside class="md:col-span-1">
    <div class="p-4 border rounded">
      <h3 class="font-semibold mb-2">Categories</h3>
      <ul class="text-sm space-y-1">
        <li><a href="#">Electronics</a></li>
        <li><a href="#">Fashion</a></li>
        <li><a href="#">Home & Garden</a></li>
      </ul>
    </div>
  </aside>

  <section class="md:col-span-3">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-2xl font-bold">Featured Products</h1>
      <div class="text-sm text-gray-500">Free shipping on select items</div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
      <!-- Placeholder product cards -->
      @for ($i = 1; $i <= 8; $i++)
      <div class="border rounded p-3">
        <div class="h-40 bg-gray-100 mb-2 flex items-center justify-center">Image</div>
        <h3 class="font-medium">Product {{ $i }}</h3>
        <div class="mt-2">
          <span class="font-bold text-primary">$19.99</span>
        </div>
        <a href="/product/{{ $i }}" class="inline-block mt-3 bg-accent text-black py-1 px-3 rounded text-sm">View</a>
      </div>
      @endfor
    </div>
  </section>
</div>
@endsection
