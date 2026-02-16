<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    // Helper function to find product by ID
    protected function findProduct($id)
    {
        return Product::findOrFail($id);
    }

    public function index()
    {
        // Fetch all products from the database
        $products = Product::all();

        // Return the products view with the products data
        return view('pages.products.index', compact('products'));
    }

    public function create()
    {
        return view('pages.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'quantity' => 'required|integer',
            'image' => 'required|image',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'image' => $imagePath,
            'user_id' => Auth::guard('admin')->id() ?? Auth::id(), // Use admin guard id, fallback to default
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    public function update(Request $request, $id)
    {
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category' => 'required|string|in:men,women,kids,electronics,cars_moto',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Find the product
        $product = $this->findProduct($id);

        // Handle the image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        } else {
            $imagePath = $product->image; // Keep the existing image if no new image is uploaded
        }

        // Update the product with new data
        $product->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'quantity' => $request->input('quantity'),
            'category' => $request->input('category'),
            'image' => $imagePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Product updated successfully');
    }

    public function edit($id)
    {
        $product = $this->findProduct($id);

        // Detailed debug to diagnose auth/session/guard issues
        Log::debug('product.edit.auth', [
            'route_id' => $id,
            'guard_admin_check' => Auth::guard('admin')->check(),
            'default_auth_check' => Auth::check(),
            'guard_admin_id' => Auth::guard('admin')->id(),
            'default_guard_id' => Auth::id(),
            'auth_default_guard' => config('auth.defaults.guard'),
            'session_driver' => config('session.driver'),
            'session_id' => session()->getId(),
            'session_keys' => array_keys(session()->all()),
            'cookies' => request()->cookies->all(),
        ]);

        return view('pages.products.edit', compact('product'));
    }

    public function destroy($id)
    {
        $product = $this->findProduct($id);

        // Delete the product image if it exists
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('dashboard')->with('success', 'Product deleted successfully!');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $user = Admin::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            // Log in explicitly using the 'admin' guard so auth:admin middleware recognizes the session
            Auth::guard('admin')->loginUsingId($user->id);
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with("success", "You have been logged in successfully!");
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    public function showMenProducts()
    {
        $menProducts = Product::where('category', 'men')->get();
        return view('men', compact('menProducts'));
    }

    public function showWomenProducts()
    {
        $womenProducts = Product::where('category', 'women')->get();
        return view('women', compact('womenProducts'));
    }

    public function kidsProducts()
    {
        $kidsProducts = Product::where('category', 'kids')->paginate(9); // Adjust the number of items per page
        return view('kids', compact('kidsProducts'));
    }
    

    public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->get();

        if ($request->ajax()) {
            return view('partials.product-list', compact('products'))->render();
        }

        return view('search-results', compact('products'));
    }

    public function electronics()
    {
        // Fetch electronics products from the database
        $electronicsProducts = Product::where('category', 'electronics')->paginate(9); // Adjust pagination as necessary
        return view('electronics', compact('electronicsProducts')); // Return the electronics view
    }
    

    public function carsAndMoto()
    {
        $products = Product::where('category', 'cars_moto')->get();
        return view('cars-moto', compact('products'));
    }

    public function showCategoryProducts($category)
    {
        $validCategories = ['men', 'women', 'kids', 'electronics', 'cars_moto'];

        if (!in_array($category, $validCategories)) {
            return redirect()->route('dashboard')->with('error', 'Invalid category');
        }

        $products = Product::where('category', $category)->get();
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        // Fetch related products based on the same category
        $relatedProducts = Product::where('category', $product->category) // Use 'category' instead of 'category_id'
            ->where('id', '!=', $id)
            ->take(4)
            ->get();

        return view('pages.products.details', compact('product', 'relatedProducts'));
    }

    public function myProducts()
    {
        // Retrieve the logged-in client via the 'client' guard
        $client = Auth::guard('client')->user();

        // Check if a client is logged in
        if (!$client) {
            return redirect()->route('client.login')->with('error', 'Please log in to view your products.');
        }

        // Retrieve the products belonging to the logged-in client via the pivot table
        $products = $client->products; // This retrieves products with their pivot data

        // Return the view with the products
        return view('products.my', compact('products'));
    }

    public function menProducts()
    {
        $menProducts = Product::where('category', 'men')->paginate(9); // Adjust the number of items per page
        return view('men', compact('menProducts'));
    }
    public function womenProducts()
{
    $womenProducts = Product::where('category', 'women')->paginate(9); // Adjust the number of items per page if needed
    return view('women', compact('womenProducts'));
}


}
