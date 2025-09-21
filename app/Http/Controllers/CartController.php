<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add($id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);


        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "price" => $product->price,
                "image" => $product->image,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product removed from cart!');
    }

    public function buySelected(Request $request)
{
    $cart = session()->get('cart', []);
    $selectedIds = $request->input('selected_items', []);

    $selectedItems = [];
    $totalAmount = 0;

    foreach ($selectedIds as $id) {
        if (isset($cart[$id])) {
            $item = $cart[$id];
            $itemTotal = $item['price'] * $item['quantity'];
            $selectedItems[$id] = $item;
            $totalAmount += $itemTotal;
        }
    }


    session()->put('selected_items', $selectedItems);
    session()->put('selected_total', $totalAmount);

    return redirect()->route('payment.show');
}

}
