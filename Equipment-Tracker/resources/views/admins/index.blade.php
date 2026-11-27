@extends('layouts.admin')

@section('title', 'Admin List')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/admin-list.css') }}">
@endsection

@section('content')

    <div class="admin-container">

        <!-- Page Header -->
        <div class="admin-header">

            <div>
                <h2>Admin List</h2>
                <p>View all registered administrator accounts.</p>
            </div>

            <div class="admin-header-actions">

                <a href="{{ route('admin.create') }}" class="add-btn">
                    + Add Admin
                </a>

                <a href="{{ route('admin.dashboard') }}" class="back-btn">
                    Back to Dashboard
                </a>

            </div>

        </div>

        <div class="admin-card">

            <!-- Desktop Admin Table -->
            <div class="desktop-admins">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Admin ID</th>
                            <th>Full Name</th>
                            <th>Email Address</th>
                            <th>Role</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($admins as $admin)
                            <tr>
                                <td>{{ $admin->employee_id }}</td>
                                <td>{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>
                                    <span class="admin-badge">
                                        {{ ucfirst($admin->role) }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="empty-message">
                                    No administrator accounts found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Mobile Admin Cards -->
            <div class="mobile-admins">

                @forelse($admins as $admin)
                    <div class="admin-item">

                        <h3>{{ $admin->name }}</h3>

                        <div class="admin-id">
                            {{ $admin->employee_id }}
                        </div>

                        <div class="admin-info">
                            <span>Email Address</span>
                            <strong>{{ $admin->email }}</strong>
                        </div>

                        <div class="admin-info">
                            <span>Role</span>
                            <strong>
                                <span class="admin-badge">
                                    {{ ucfirst($admin->role) }}
                                </span>
                            </strong>
                        </div>

                    </div>

                @empty

                    <div class="empty-message">
                        No administrator accounts found.
                    </div>
                @endforelse

            </div>

        </div>

    </div>

@endsection
