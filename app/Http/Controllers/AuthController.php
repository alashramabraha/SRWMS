<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display Registration Page
    public function showRegister()
    {
        return view('auth.register');
    }


    // Register a New Customer
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => 'customer',
            'is_active' => true,
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/')
            ->with('success', 'Your account has been created successfully!');
    }


    // Display Login Page
    public function showLogin()
    {
        return view('auth.login');
    }


    // Login User
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials['is_active'] = true;

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'customer') {
                return redirect('/customer/dashboard');
            }

            if ($user->role === 'manager') {
                return redirect('/manager/dashboard');
            }

            if ($user->role === 'technician') {
                return redirect('/technician/dashboard');
            }

            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has an invalid role.']);
        }

        return back()
            ->withErrors(['email' => 'Invalid credentials or inactive account.'])
            ->onlyInput('email');
    }


    // Logout User
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have logged out successfully.');
    }
}