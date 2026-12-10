<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home()
{
    $products = Product::where('status', 'published')->get();

    return view('home', compact('products'));
}
    public function index()
    {
      $products= Product::all();

      return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     $validated= $request->validate([
        'name'=> 'required|string|max:255',
        'description'=> 'required|string|max:5000',
        'price'=> 'required|numeric',
        'stock'=> 'required|integer',
        'status'=> 'required|in:draft,published',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
     ]);
          if($request->hasFile('image')){
           $validated['image'] = $request->file('image') ->store('products','public');
          }
//$request->user() retrieves the currently authenticated user and create($validated) creates the product and automatically assigns the correct user_id.
       $request->user()->products()->create($validated);

     return redirect()->route('products.create')->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product= Product::findOrFail($id);

        return view('products.show',compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product= Product::findOrFail($id);

        return view('products.edit',compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       $validated= $request->validate([

        'name'=> 'required|string|max:255',
        'description'=> 'required|string|max:5000',
        'price'=> 'required|numeric',
        'stock'=> 'required|integer',
        'status'=> 'required|in:draft,published',
        'image'=> 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
     ]);
        $product= Product::findOrFail($id);

        if($request->hasFile('image')) {
          $imagePath= $request->file('image') ->store('products','public');

//This code deletes the old image file from your storage folder when an administrator uploads a replacement.
          if($product->image) {
            Storage::disk('public') ->delete($product->image);
          }
          $validated['image'] = $imagePath;
        }

        $product->update($validated);
        

      return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    $product = Product::findOrFail($id);

    $product->delete();

    return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
}
}