<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function viewCart()
    {
        // Retrieve cart items from the session
        $cart = Session::get('cart', []);

        // Pass the cart data to the view
        return view('pages.cart', compact('cart'));
    }

    public function addToCart(Request $request)
    {
        $product = $request->only(['id', 'name', 'price', 'quantity']);
        $cart = Session::get('cart', []);
        $cart[] = $product;
        Session::put('cart', $cart);

        return response()->json(['message' => 'Product added to cart successfully!']);
    }

    public function removeFromCart($index)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$index])) {
            unset($cart[$index]);
            Session::put('cart', $cart);
        }

        return redirect()->route('cart.view')->with('success', 'Item removed from cart.');
    }
}
