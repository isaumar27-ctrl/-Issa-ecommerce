<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
  public function index()
  {

  $cart= session()->get('cart',[]);

  return view('cart.index',compact('cart'));
}
  public function add($id)
  {
     $product = Product::findOrFail($id);
//retrieve the customer's existing cart.Because you don't want to replace everything in the cart whenever another product is added.
    $cart = session()->get('cart', []);
//Check whether the product is already in the cart
       if (isset($cart[$id])) {
      $cart[$id]['quantity'] = $cart[$id]['quantity'] + 1;
    } else {
       $cart[$id] = [
        'name' => $product->name,
        'quantity' => 1,
        'price' => $product->price
    ];
}
    session()->put('cart', $cart);

    return redirect()->back()->with('success', 'Product added to cart successfully!');
  }
//This retrieves the customer's cart from the session.
  public function checkout()
{
    $cart = session()->get('cart', []);

    return view('cart.checkout', compact('cart'));
}
}
