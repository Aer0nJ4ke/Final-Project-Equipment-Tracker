<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Show user login
    public function userLogin()
    {
        return view('auth.login');
    }

    // Show admin login
    public function adminLogin()
    {
        return view('auth.admin-login');
    }

    // Process user login
    public function authenticateUser(Request $request)
    {
        // Clear any previous authenticated session
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // Prevent admin from using employee login
            if (Auth::user()->role !== 'user') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Please use the correct login page.'
                ]);
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.'
        ])->onlyInput('email');
    }

    // Process admin login
    public function authenticateAdmin(Request $request)
    {
        // Clear any previous authenticated session
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Administrator access only.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Invalid admin credentials.',
        ]);
    }
}
