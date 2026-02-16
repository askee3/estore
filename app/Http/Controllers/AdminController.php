<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session as FacadesSession;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function home()
    {
        $products = Product::all();
        return view('pages.home', compact('products'));
    }

    public function indexLogin()
    {
        return view('pages.login');
    }


    public function index()
    {
        $admins = Admin::all(); // Fetch all admins
        $totalAdmins = $admins->count(); // Count total admins
        return view('pages.admins.index', compact('admins', 'totalAdmins'));
    }

    public function dashboard()
    {
        $totalAdmins = Admin::count(); // Count total admins
        $recentAdmins = Admin::orderBy('created_at', 'desc')->take(5)->get(); // Get latest 5 admins
        $totalProducts = Product::count(); // Count total products
        $recentProducts = Product::orderBy('created_at', 'desc')->take(5)->get(); // Get latest 5 products

        return view('pages.dashboard', compact('totalAdmins', 'recentAdmins', 'totalProducts', 'recentProducts'));
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate(); // Regenerate session to prevent session fixation attacks
            return redirect()->route('dashboard')->with("success", "Welcome back!");
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    


    public function indexRegister()
    {
        return view('pages.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        Auth::guard('admin')->login($admin); // ✅ Login as admin immediately

        return redirect()->route('dashboard')->with('success', 'Account created and logged in as admin.');
    }


    // عرض نموذج إنشاء مستخدم جديد
    public function create()
    {
        return view('pages.admins.create');
    }
    public function showDashboard()
    {
        // Fetch the total number of admins from your database (or any other logic)
        $totalAdmins = Admin::count(); // Assuming you have an Admin model

        // Pass the variable to the view
        return view('pages.dashboard', compact('totalAdmins'));
    }

    // تخزين مستخدم جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:6|confirmed',
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admins.index')->with('success', 'Admin created successfully!');
    }

    // عرض نموذج تعديل المستخدم
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('pages.admins.edit', compact('admin'));
    }

    // تحديث بيانات المستخدم
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
        ]);

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $admin->password,
        ]);

        return redirect()->route('admins.index')->with('success', 'Admin updated successfully!');
    }

    public function show($id)
    {
        $admin = Admin::findOrFail($id);
        return view('pages.admins.show', compact('admin'));
    }

    // حذف مستخدم
    public function destroy($id)
    {
        // Ensure that the admin is authenticated
        if (Auth::guard('admin')->check()) {
            $admin = Admin::findOrFail($id);

            // Check if the logged-in admin is deleting themselves (if desired)
            if (Auth::id() === $admin->id) {
                return redirect()->route('dashboard')->with('error', 'You cannot delete your own account.');
            }

            $admin->delete();

            return redirect()->route('dashboard')->with('success', 'Admin deleted successfully!');
        }

        // If the user is not authenticated, redirect to login
        return redirect()->route('login')->with('error', 'You must be logged in to perform this action');
    }
}
