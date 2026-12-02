<h1>All Customer Orders</h1>

@foreach ($orders as $order)

    <h3>Order ID: {{ $order->id }}</h3>

    <p>Customer ID: {{ $order->user_id }}</p>

    <p>Total Amount: {{ $order->total_amount }}</p>

    <p>Status: {{ $order->status }}</p>

    <a href="{{ route('orders.show',$order->id) }}">View Order</a>

    <hr>

@endforeach



