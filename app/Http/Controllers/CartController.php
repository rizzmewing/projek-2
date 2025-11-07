<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();
        return view('cart.index', compact('products', 'cart'));
    }

    public function add(Product $product)
    {
        $cart = session('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + 1;
        session(['cart' => $cart]);

        return redirect()->back()->with('success','Produk ditambahkan ke keranjang.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success','Keranjang dibersihkan.');
    }
}
