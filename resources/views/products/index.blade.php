@extends('layouts.shop')

@section('title', 'Products - Issa Online Shop')

@section('content')



@if (session('success'))
<p> {{ session('success') }} </p>
@endif

<h1>View Available Products</h1>

   
@forelse ($products as $product)

<p> {{ $product->name}} </p>

@if ($product->image)
    <img src="{{ asset('storage/' . $product->image) }}" width="200" alt="{{ $product->name }}">
@endif

<p> {{ $product->description}} </p>

<p> {{ $product->price}} </p>

<p> {{ $product->stock}} </p>

<p> {{ $product->status}} </p>

<a href="{{ route('products.show', $product->id) }}"> View Product</a>

<a href="{{ route('cart.add', $product->id) }}"> Add to Cart</a>

@if(auth()->check() && auth()->user()->role == 'admin')
<form action="{{ route('products.destroy', $product->id) }}" method="POST">
@csrf
@method('DELETE')

<button type="submit" onclick="return confirm('Are you sure you want to delete this product?')">Delete Product</button>
</form>
@endif
<hr>

@empty
<p> No Products Available</p>
@endforelse

@endsection