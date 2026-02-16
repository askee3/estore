<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validate basic fields (no more role)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);

        // Create the admin user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('pages.dashboard')->with('success', 'Welcome to your admin dashboard!');
    }

    public function adminDashboard()
    {
        $totalAdmins = User::count(); // just counts all users now
        return view('pages.dashboard', compact('totalAdmins'));
    }
    public function dashboard()
    {
        return view('pages.dashboard'); // No more totalAdmins
    }
    

}
