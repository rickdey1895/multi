@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  <div class="md:col-span-2">
    <div class="h-80 bg-gray-100 flex items-center justify-center mb-4">Product Image</div>
    <h1 class="text-2xl font-bold">Product Title</h1>
    <p class="text-primary text-xl font-semibold mt-2">$29.99</p>
    <p class="mt-4 text-gray-700">Product description placeholder. Add details about features, specifications, and shipping info here.</p>
  </div>

  <aside class="p-4 border rounded">
    <form>
      <div class="mb-3">
        <label class="block text-sm">Quantity</label>
        <input type="number" value="1" class="w-full border rounded p-2">
      </div>
      <button class="w-full bg-primary text-white py-2 rounded">Add to Cart</button>
      <a href="/checkout" class="block mt-3 text-center text-sm">Buy Now</a>
    </form>
  </aside>
</div>
@endsection
