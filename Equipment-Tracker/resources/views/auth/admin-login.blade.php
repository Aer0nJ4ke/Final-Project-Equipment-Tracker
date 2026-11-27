@extends('layouts.auth')

@section('title', 'Admin Login')

@section('content')

    <h2>E-Tracker</h2>
    <p>Administrator Login</p>

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter admin email" required>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter admin password" required>
        </div>

        <button type="submit">Login as Admin</button>
    </form>

    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('login') }}" style="color: #2563eb; text-decoration: none; font-size: 14px;">
            ← Back to Login
        </a>
    </div>

@endsection
