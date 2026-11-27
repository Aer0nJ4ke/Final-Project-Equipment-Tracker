@extends('layouts.admin')

@section('title', 'Add Administrator')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/admin-form.css') }}">
@endsection

@section('content')

    <div class="admin-form-container">

        <h2>Add Administrator</h2>
        <p>Create a new administrator account for E-Tracker.</p>

        <form method="POST" action="{{ route('admin.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter full name"
                    required>
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    placeholder="Enter email address" required>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password (minimum 8 characters)"
                    required>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    placeholder="Confirm password" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="save-btn">
                    Add Administrator
                </button>

                <a href="{{ route('admin.list') }}" class="cancel-btn">
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection
