<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('products')->get();
        return response()->json($users);
    }

    public function attachProduct(Request $request, $userId, $productId)
    {
        $user = User::findOrFail($userId);
        $product = Product::findOrFail($productId);

        $user->products()->attach($product, [
            'quantity' => $request->quantity ?? 1,
            'price' => $product->price
        ]);

        return response()->json(['message' => 'Product added to user']);
    }

    public function showLoginForm()
    {
        return view('pages.user.login'); // Ensure this file exists: resources/views/pages/user/login.blade.php
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('pages.home')->with("success", "You are logged in!");
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    public function indexRegister()
    {
        return view('pages.user.register'); // Make sure this file exists
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('pages.home')->with("success", "Account created and logged in successfully!");
    }

    public function showHome()
    {
        return redirect()->route('home');
    }

    public function myProducts()
    {
        $user = Auth::user();
        $products = $user->products;
        return view('products.my-products', compact('products'));
    }
}
