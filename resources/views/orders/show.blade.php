@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

<h1>Order Details</h1>

<p>Order ID: {{ $order->id }}</p>

<p>Status: {{ $order->status }}</p>

<form action="{{ route('orders.update', $order->id) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Update Order Status</label>

    <select name="status">
        <option value="pending">Pending</option>
        <option value="confirmed">Confirmed</option>
        <option value="processing">Processing</option>
        <option value="shipped">Shipped</option>
        <option value="delivered">Delivered</option>
    </select>

    <button type="submit">Update Status</button>

</form>

<h3>Delivery Details</h3>

<p>Delivery Address: {{ $order->delivery_address }}</p>

<p>Phone Number: {{ $order->phone }}</p>

<p>Total Amount: {{ $order->total_amount }}</p>

<h3>Ordered Products</h3>

@foreach ($order->orderItems as $item)

    <p>Product Name: {{ $item->product->name }}</p>

    <p>Quantity: {{ $item->quantity }}</p>

    <p>Price: {{ $item->price }}</p>

    <p>Subtotal: {{ $item->subtotal }}</p>

    <hr>

@endforeach

<a href="{{ route('orders.index',) }}">Back To All Orders</a>

<form action="{{ route('orders.destroy', $order->id) }}" method="POST">
@csrf

@method('DELETE')

<button type="submit" onclick="return confirm('Are You Sure You Want To Delete The Order?')">
    Delete Order</button>

</form>