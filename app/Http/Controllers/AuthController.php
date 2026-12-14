<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Authenticate user
    public function login(Request $request)
    {
        // Validate login details and selected role
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:parent,ngo_admin',
        ]);

        // Match credentials with the selected role
        $credentials = [
            'username' => $validated['username'],
            'password' => $validated['password'],
            'u_role' => $validated['role'],
        ];

        // Attempt authentication
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // Check account status
            if (Auth::user()->u_acc_status !== 'active') {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'username' => 'Your account is inactive.'
                ])->withInput($request->only('username', 'role'));
            }

            // Redirect to dashboard after successful login
            return redirect()->intended('/dashboard');
        }

        // Login failed
        return back()->withErrors([
            'username' => 'Invalid username, password or selected role.'
        ])->withInput($request->only('username', 'role'));
    }

    // Logout authenticated user
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
