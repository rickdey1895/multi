@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Your Cart</h1>
<div class="bg-white border rounded p-4">
  <p class="text-sm text-gray-600">You have 2 items in your cart.</p>
  <div class="mt-4 space-y-3">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <div class="w-16 h-16 bg-gray-100 flex items-center justify-center">Img</div>
        <div>
          <div class="font-medium">Product A</div>
          <div class="text-sm text-gray-500">Qty: 1</div>
        </div>
      </div>
      <div class="font-semibold">$19.99</div>
    </div>
  </div>

  <div class="mt-6 text-right">
    <a href="/checkout" class="bg-primary text-white py-2 px-4 rounded">Proceed to Checkout</a>
  </div>
</div>
@endsection
