<?php

namespace App\Http\Controllers;

use App\Models\UserAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Display Administrator List
    public function index()
    {
        $admins = UserAccount::where('role', 'admin')
            ->orderBy('name', 'asc')
            ->get();

        return view('admins.index', compact('admins'));
    }

    // Display Add Admin Form
    public function create()
    {
        return view('admins.create');
    }

    // Save New Administrator
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_acount,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        UserAccount::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return redirect()
            ->route('admin.list')
            ->with('success', 'Administrator added successfully!');
    }
}
