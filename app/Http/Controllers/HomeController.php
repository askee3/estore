<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Paginate the products, 12 per page
        $products = Product::paginate(12);

        return view('pages.home', compact('products'));
    }
}
