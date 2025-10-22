@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Checkout</h1>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
  <form class="p-4 border rounded">
    <h2 class="font-semibold mb-3">Billing Details</h2>
    <label class="block text-sm">Full name</label>
    <input class="w-full border rounded p-2 mb-2" />
    <label class="block text-sm">Address</label>
    <input class="w-full border rounded p-2 mb-2" />
    <label class="block text-sm">Payment method</label>
    <select class="w-full border rounded p-2">
      <option>Stripe</option>
      <option>PayPal</option>
    </select>
  </form>

  <aside class="p-4 border rounded">
    <h3 class="font-semibold">Order Summary</h3>
    <div class="mt-2">
      <div class="flex justify-between">
        <div>Items</div><div>$39.98</div>
      </div>
      <div class="flex justify-between mt-2 font-bold">
        <div>Total</div><div>$39.98</div>
      </div>
    </div>
    <button class="mt-4 w-full bg-accent py-2 rounded">Place Order</button>
  </aside>
</div>
@endsection
