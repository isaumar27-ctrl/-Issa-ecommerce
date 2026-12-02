@extends('layouts.shop')

@section('title', 'Shopping Cart - Issa Online Shop')

@section('content').


@if (session('error'))
    <p>{{ session('error') }}</p>
@endif

<h1>Shopping Cart</h1>
@php
    $total = 0;
@endphp

@forelse($cart as $item)

  @php
    $subtotal = $item['price'] * $item['quantity'];
    $total = $total + $subtotal;
@endphp

    <h3>{{ $item['name'] }}</h3>

    <p>Price: {{ number_format($item['price']) }}</p>

    <p>Quantity: {{ $item['quantity'] }}</p>

@empty

    <p>Your shopping cart is empty.</p>

@endforelse

<h3>Total: {{ number_format($total) }}</h3>

<a href="{{ route('cart.checkout') }}">Proceed to Checkout</a>


@endsection