<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        'rating' => 'nullable|numeric|min:1|max:5',
        'reviews_count' => 'nullable|integer'
    ]);


    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
    }


    $product = new Product();
    $product->name = $request->name;
    $product->description = $request->description;
    $product->price = $request->price;
    $product->image = $imagePath;
    $product->rating = $request->rating ?? 5;
    $product->reviews_count = $request->reviews_count ?? 0;
    $product->save();

    return redirect()->route('admin.products.index')->with('success', 'Product added successfully!');
}

public function home()
    {
        $products = Product::all();
        return view('home', compact('products'));
    }
public function show($id)
    {
        $products = Product::find($id);
        return view('product', compact('products'));
    }
public function search(Request $request)
    {
        return $request;
    }

}
