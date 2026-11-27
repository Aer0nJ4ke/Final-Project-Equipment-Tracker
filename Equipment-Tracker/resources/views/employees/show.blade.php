@extends('layouts.admin')

@section('title', 'Employee Details')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/employee.css') }}">
@endsection

@section('content')

    <div class="employee-details-container">

        <!-- Page Heading -->
        <div class="employee-header">
            <h2>Employee Details</h2>
            <p>View the complete information of this employee.</p>
        </div>

        <div class="employee-card">

            <!-- Employee Profile -->
            <div class="employee-profile">

                <h2>{{ $employee->name }}</h2>

                <p class="employee-id">
                    {{ $employee->employee_id }}
                </p>

            </div>

            <!-- Employee Information -->
            <div class="details-grid">

                <div class="detail-item">
                    <label>Email Address</label>
                    <p>{{ $employee->email }}</p>
                </div>

                <div class="detail-item">
                    <label>Department</label>
                    <p>{{ $employee->department ?: 'Not specified' }}</p>
                </div>

                <div class="detail-item">
                    <label>Contact Number</label>
                    <p>{{ $employee->contact_number }}</p>
                </div>

                <div class="detail-item">
                    <label>Authority Level</label>
                    <p>
                        <span class="authority-badge">
                            Level {{ $employee->authority_level }}
                        </span>
                    </p>
                </div>

            </div>

            <!-- Employee QR Code -->
            <div class="qr-section">

                <h3>Employee QR Code</h3>

                @if ($employee->qr_code)
                    <img src="{{ asset('storage/qrcodes/' . $employee->qr_code . '.png') }}" alt="Employee QR Code">

                    <p>Scan this QR code to verify employee identity.</p>
                @else
                    <p>No QR code available.</p>
                @endif

            </div>

            <!-- Back Button -->
            <div class="details-actions">

                <a href="{{ route('admin.employees.index') }}" class="back-btn">
                    Back to Employees List
                </a>

            </div>

        </div>

    </div>

@endsection
