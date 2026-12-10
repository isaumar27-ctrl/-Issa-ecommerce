<?php

namespace App\Http\Controllers;
use App\Models\OrderItem;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders= Order::all();

        return view('orders.index',compact('orders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     $request->validate([
        'delivery_address' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
    ]);
     //We are retrieving the customer's cart from the session.
        $cart = session()->get('cart', []);

      //This checks whether the retrieved cart contains products.
        if (empty($cart)) {
    return redirect()->back()->with('error', 'Your cart is empty!');
}
  // Calculate the total order amount 
      $total = 0;

      //This goes through each product in the cart, one at a time.
      //To calculate the total amount of all products in the cart.
      foreach ($cart as $item) {
         $total = $total + ($item['price'] * $item['quantity']);
}

   $order = Order::create([
    'user_id' => auth()->id(),
    'delivery_address' => $request->delivery_address,
    'phone' => $request->phone,
    'total_amount' => $total,
]);
 //Its responsibility is to save every purchased product into the order_items table. 
 //	The array key ($id -product ID) and 	The product's information($item)
foreach ($cart as $id => $item) {
    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $id,
        'quantity' => $item['quantity'],
        'price' => $item['price'],
        'subtotal' => $item['price'] * $item['quantity'],
    ]);
}

// Clear the cart
session()->forget('cart');

// Redirect after placing the order
return redirect()->route('orders.show', $order->id)
    ->with('success', 'Your order has been placed successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         //This loads the actual product information alongside each order item.
      $order = Order::with('orderItems.product')->findOrFail($id);

      return view('orders.show', compact('order'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
     $request->validate([
        'status' => 'required|in:pending,confirmed,processing,shipped,delivered',
    ]);

         $order = Order::findOrFail($id);

         $order->update(['status' => $request->status,
          ]);

    return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $order= Order::findOrFail($id);

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');

    }
}
