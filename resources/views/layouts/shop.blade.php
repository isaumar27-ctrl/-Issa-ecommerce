<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Issa Online Shop')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>


    <!-- Header -->
<header class="header">

<h1>Issa Online Shop</h1>

<nav>
<a href="{{ route('home') }}">Home</a>

<a href="{{ route('products.index') }}">Products</a>

<a href="{{ route('cart.index') }}">My Cart</a>
<!--guest displays Login and Register when the customer is logged out-->
<!--auth displays Logout when the customer is logged in-->
@guest
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('register') }}">Register</a>
@endguest

@auth
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endauth
</nav>

<div class="icons">
<span>♡</span>
<span>♙</span>
<span>🛒</span>
</div>

</header>

@yield('content')

<!-- Footer -->
    <footer>

<p>Copyright &copy; 2026 Issa Online Shop. All Rights Reserved.</p>

    </footer>

</body>
</html>