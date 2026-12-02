<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {

    $totalProducts = Product::count();

    $publishedProducts = Product::where('status', 'published')->count();

    $pendingOrders = Order::where('status','pending') ->count();

    $totalOrders = Order::count();

        return view('dashboard',compact('totalProducts','publishedProducts','totalOrders','pendingOrders'));
    }
}
