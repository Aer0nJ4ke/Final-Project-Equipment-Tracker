@extends('layouts.admin')

@section('title', 'Register Employee')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/employee.css') }}">
@endsection

@section('content')

    <div class="employee-form-container">

        @if (session('success') && session('qr_code'))
            <!-- Success Page: Show Only QR Code -->
            <div class="success-card">

                <div class="success-icon">✓</div>

                <h2>Employee Registered Successfully!</h2>

                <p>
                    The employee account has been created and the QR code has been sent to the employee's email.
                </p>

                <div class="qr-container">

                    <h3>Employee QR Code</h3>

                    <img src="{{ asset('storage/qrcodes/' . session('qr_code') . '.png') }}" alt="Employee QR Code"
                        width="200" height="200"
                        style="display:block; width:200px; max-width:100%; height:auto; margin:0 auto;">
                    <p class="qr-code-text">
                    QR Code: {{ session('qr_code') }}
                    </p>

                </div>

                <a href="{{ route('admin.employees.index') }}" class="list-btn">
                    Back to Employees List
                </a>

            </div>
        @else
            <!-- Registration Form -->
            <div class="employee-header">
                <h2>Register New Employee</h2>
                <p>Enter the employee's personal and employment information.</p>
            </div>

            <div class="employee-card">

                <form method="POST" action="{{ route('admin.employees.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            placeholder="Enter full name" required>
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
                        <label for="department">Department</label>
                        <input type="text" id="department" name="department" value="{{ old('department') }}"
                            placeholder="Enter department" required>
                        @error('department')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="contact_number">Contact Number</label>
                        <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}"
                            placeholder="Enter contact number" required>
                        @error('contact_number')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="authority_level">Authority Level</label>
                        <select id="authority_level" name="authority_level" required>
                            <option value="">Select authority level</option>
                            <option value="1" {{ old('authority_level') == '1' ? 'selected' : '' }}>Level 1</option>
                            <option value="2" {{ old('authority_level') == '2' ? 'selected' : '' }}>Level 2</option>
                            <option value="3" {{ old('authority_level') == '3' ? 'selected' : '' }}>Level 3</option>
                        </select>
                        @error('authority_level')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Create login password" required>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-actions">

                        <button type="submit" class="save-btn">
                            Register Employee
                        </button>

                        <a href="{{ route('admin.employees.index') }}" class="cancel-btn">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        @endif

    </div>

@endsection
