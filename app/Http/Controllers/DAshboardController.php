<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Fetch total admins
        $totalAdmins = User::where('role', 'admin')->count();

        // Fetch total products
        $totalProducts = Product::count();

        // Fetch recent admins (latest 5)
        $recentAdmins = User::where('role', 'admin')->latest()->take(5)->get();

        // Fetch recent products (latest 5)
        $recentProducts = Product::latest()->take(5)->get();

        // Pass variables to the view
        return view('pages.dashboard', compact('totalAdmins', 'totalProducts', 'recentAdmins', 'recentProducts'));
    }
}
