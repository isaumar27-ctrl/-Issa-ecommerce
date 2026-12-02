@extends('layouts.shop')

@section('title', 'Checkout - Issa Online Shop')

@section('content')


@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

<h1>Checkout</h1>

<h2>Order Summary</h2>

@forelse($cart as $item)
    <p>{{ $item['name'] }}</p>
    <p>Price: {{ number_format($item['price']) }}</p>
    <p>Quantity: {{ $item['quantity'] }}</p>

@empty
    <p>Your cart is empty.</p>
@endforelse

<h2>Delivery Details</h2>

    <form action="{{ route('orders.store') }}" method="POST">
    @csrf
    
    <label>Delivery Address</label>
    <input type="text" name="delivery_address">

    @error('delivery_address')
    <p>{{ $message }}</p>
@enderror

    <label>Phone Number</label>
  <input type="text" name="phone">

  @error('phone')
    <p>{{ $message }}</p>
@enderror
   <button type="submit">Place Order</button>

  </form>

  @endsection
