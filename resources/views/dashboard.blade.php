<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

<div class="p-6">

    <h3 class="mb-4">Dashboard Overview</h3>

    <div class="grid grid-cols-2 gap-4">

        <div class="bg-white p-4 shadow border border-gray-300 rounded">
            <h3>Total Products</h3>
            <p>{{ $totalProducts }}</p>
        </div>

        <div class="bg-white p-4 shadow border border-gray-300 rounded">
            <h3>Published Products</h3>
            <p>{{ $publishedProducts }}</p>
        </div>

      <div class="bg-white p-4 shadow border border-gray-300 rounded">
            <h3>Total Orders</h3>
            <p>{{ $totalOrders }}</p>
        </div>

        <div class="bg-white p-4 shadow border border-gray-300 rounded">
            <h3>Pending Orders</h3>
            <p>{{ $pendingOrders }}</p>
        </div>

    </div>

    <div class="w-full text-center">

    <h3 class="mt-6 mb-4">Quick Links</h3>

    <div class="flex justify-center gap-4">

        <a href="{{ route('products.index') }}">Manage Products</a>

        <a href="{{ route('orders.index') }}">View Orders</a>

        <a href="{{ route('products.create') }}">Create Product</a>

    </div>

</div>
</x-app-layout>
