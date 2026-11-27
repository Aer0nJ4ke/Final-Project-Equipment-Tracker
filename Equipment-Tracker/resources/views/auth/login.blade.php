@extends('layouts.auth')

@section('title', 'Employee Login')

@section('content')

    <h2>E-Tracker</h2>
    <p>Employee Login</p>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('admin.login') }}" style="color: #2563eb; text-decoration: none; font-size: 14px;">
            Admin Login
        </a>
    </div>

@endsection
