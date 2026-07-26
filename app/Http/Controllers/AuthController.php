<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string'
        ]);

         
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'role' => $request->role,
            'credits' => ($request->role == 'student') ? 15 : 0 ,
        ]);

        
        return redirect()->route('login')->with('success', 'Account created! Please login.');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|string|email',
        'password' => 'required|string',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Check user role for redirection
        if (strtolower($user->role) === 'admin') {
    return redirect()->route('admin.dashboard');
}

        // Student ya normal user ke liye logic
        return redirect()->intended(route('home'))->with('success', 'Welcome back!');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
}


// logout 
public function logout(Request $request)
{
    Auth::logout(); 

    $request->session()->invalidate(); 
    $request->session()->regenerateToken();

    return redirect('/')->with('success', 'Logged out successfully!'); 
}
}