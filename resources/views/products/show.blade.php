@extends('layouts.shop')

@section('title', 'Product Details - Issa Online Shop')

@section('content')

    <h1>Product Details</h1>

    <h3>{{ $product->name }}</h3>

@if ($product->image)
    <img src="{{ asset('storage/' . $product->image) }}" width="300" alt="{{ $product->name }}">
@endif

    <p>Description: {{ $product->description }}</p>

    <p>Price: {{ $product->price }}</p>

    <p>Stock: {{ $product->stock }}</p>

    <p>Status: {{ $product->status }}</p>

    <a href="{{ route('products.index') }}">Back to Products</a>

    
@endsection