
@extends('layouts.shop')

@section('title', 'Home - Issa Online Shop')

@section('content')



<!-- Main Page Layout -->
<div class="page-layout">

<!-- Left Sidebar -->
<aside class="sidebar">

<h2>Shop</h2>

<nav>
<a href="{{ route('products.index') }}">All Products</a>
</nav>

<h2>My Account</h2>

    <nav>
    <a href="{{ route('orders.index') }}">My Orders</a>
    <a href="{{ route('cart.index') }}">Shopping Cart</a>
    </nav>

</aside>


<!-- Right Content -->
<main class="content">

<!-- Welcome Section -->
<section id="home">

<h2>Welcome to Issa Online Shop</h2>

<p>Find quality products at affordable prices.</p>

<p>Browse our products and place your order today.</p>

 </section>

<!-- Products Section -->
<section id="all-products">

 <h2>Our Products</h2>

 @forelse ($products as $product)

<article class="product">

    <!-- Product Image -->
 @if ($product->image)
<img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="200" >

@else
<p>No image available</p>
@endif

<!-- Product Information -->
<h3>{{ $product->name }}</h3>

<p>{{ $product->description }}</p>

<p class="price">Price: UGX {{ number_format($product->price) }}</p>

<p class="stock"> Available Stock: {{ $product->stock }} </p>

<!-- Product Actions -->

<a class="product-btn" href="{{ route('products.show', $product->id) }}">  View Product </a>

<a class="product-btn" href="{{ route('cart.add', $product->id) }}">Add to Cart</a>

</article>


@empty

<p>No products are currently available.</p>

@endforelse

</section>

 </main>
</div>


@endsection