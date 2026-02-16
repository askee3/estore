<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::guard('admin')->attempt($credentials)) {
        // Regenerate session to prevent session fixation attacks
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    return redirect()->route('login')->withErrors(['error' => 'Invalid credentials']);
}

    // Logout function
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
