<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::with('products')->get();
        return response()->json($clients);
    }

    public function attachProduct(Request $request, $clientId, $productId)
    {
        $client = Client::findOrFail($clientId);
        $product = Product::findOrFail($productId);

        $client->products()->attach($product, [
            'quantity' => $request->quantity ?? 1,
            'price' => $product->price
        ]);

        return response()->json(['message' => 'Product added to client']);
    }

    public function showLoginForm()
    {
        return view('pages.client.login'); // Ensure this file exists
    }

    public function login(Request $request)
    {
        // Validate the login credentials
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Attempt to authenticate the client
        if (Auth::guard('client')->attempt($credentials, $request->has('remember'))) {
            // Regenerate the session to prevent session fixation
            $request->session()->regenerate();

            // Redirect to the home page with a success message
            return redirect()->route('pages.home')->with("success", "You are logged in!");
        }

        // If authentication fails, return back with an error message
        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    public function indexRegister()
    {
        return view('pages.client.register'); // Ensure client/register.blade.php exists
    }

    public function register(Request $request)
    {
        // Validate the client registration form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Create a new client record in the database
        $client = Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password for security
        ]);

        // Optionally log the client in after registration
        Auth::guard('client')->login($client);

        // Redirect the client to the home page or any desired route
        return redirect()->route('pages.home')->with("success", "Account created and logged in successfully!");
    }


    public function showHome()
    {
        return redirect()->route('home'); // Ensure 'pages.home' route exists in routes/web.php
    }

    public function showRegisterForm()
    {
        return view('pages.client.register');  // Replace with the actual view path
    }

    public function myProducts()
    {
        // Retrieve the logged-in user
        $user = Auth::user();

        // Check if the user is authenticated and has the 'client' role
        if (!$user) {
            return redirect()->route('client.login')->with('error', 'Please log in to view your products.');
        }

        // Redirect to the dashboard if the user is an admin
        if ($user->role === 'admin') {
            return redirect()->route('dashboard')->with('success', 'Welcome to the admin dashboard!');
        }

        // Ensure the user is a client
        if ($user->role !== 'client') {
            return redirect()->route('client.login')->with('error', 'Access denied. Only clients can view this page.');
        }

        // Retrieve the products associated with the client
        $products = $user->products ?? collect(); // Use an empty collection if no products are found

        // Return the view with the products
        return view('pages.products.my', compact('products'));
    }
}
