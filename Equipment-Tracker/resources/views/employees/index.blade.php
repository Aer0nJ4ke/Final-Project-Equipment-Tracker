@extends('layouts.admin')

@section('title', 'Employees List')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/employee.css') }}">
@endsection

@section('content')

    <!-- Page Header -->
    <div class="employees-header">

        <h2>Employees List</h2>

        <a href="{{ route('admin.employees.create') }}" class="register-button">
            + Register Employee
        </a>

    </div>

    <!-- Search Employee -->
    <form method="GET" action="{{ route('admin.employees.index') }}" class="employee-search">

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Employee ID or Name...">

        <button type="submit" class="search-button">
            Search
        </button>

    </form>

    <div class="employees-container">

        <!-- Desktop Employees Table -->
        <div class="desktop-employees">

            <table>

                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Contact Number</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->employee_id }}</td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->department }}</td>
                            <td>{{ $employee->contact_number }}</td>

                            <td class="employee-actions">

                                <a href="{{ route('admin.employees.show', $employee->id) }}" class="view-button">
                                    View
                                </a>

                                <a href="{{ route('admin.employees.edit', $employee->id) }}" class="edit-button">
                                    Edit
                                </a>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">
                                No employees registered yet.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Mobile Employee Cards -->
        <div class="mobile-employees">

            @forelse($employees as $employee)
                <div class="employee-list-card">

                    <h3>{{ $employee->name }}</h3>

                    <div class="employee-id">
                        {{ $employee->employee_id }}
                    </div>

                    <div class="employee-info">
                        <span>Department</span>
                        <strong>{{ $employee->department }}</strong>
                    </div>

                    <div class="employee-info">
                        <span>Contact Number</span>
                        <strong>{{ $employee->contact_number }}</strong>
                    </div>

                    <div class="mobile-employee-actions">

                        <a href="{{ route('admin.employees.show', $employee->id) }}" class="view-button">
                            View
                        </a>

                        <a href="{{ route('admin.employees.edit', $employee->id) }}" class="edit-button">
                            Edit
                        </a>

                    </div>

                </div>

            @empty

                <div class="empty-state">
                    No employees registered yet.
                </div>
            @endforelse

        </div>

    </div>

@endsection
