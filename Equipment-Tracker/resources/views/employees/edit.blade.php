@extends('layouts.admin')

@section('title', 'Edit Employee')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/employee.css') }}">
@endsection

@section('content')

    <div class="employee-edit-container">

        <div class="employee-header">
            <h2>Edit Employee</h2>
            <p>Update the employee's information below.</p>
        </div>

        <div class="employee-card">

            <!-- Update Employee Form -->
            <form method="POST" action="{{ route('admin.employees.update', $employee->id) }}">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Employee ID</label>
                    <input type="text" value="{{ $employee->employee_id }}" disabled>
                </div>

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}" required>
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}"
                        required>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="department">Department</label>
                    <input type="text" id="department" name="department"
                        value="{{ old('department', $employee->department) }}" required>
                    @error('department')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number"
                        value="{{ old('contact_number', $employee->contact_number) }}" required>
                    @error('contact_number')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="authority_level">Authority Level</label>
                    <select id="authority_level" name="authority_level" required>

                        <option value="1"
                            {{ old('authority_level', $employee->authority_level) == 1 ? 'selected' : '' }}>
                            Level 1
                        </option>

                        <option value="2"
                            {{ old('authority_level', $employee->authority_level) == 2 ? 'selected' : '' }}>
                            Level 2
                        </option>

                        <option value="3"
                            {{ old('authority_level', $employee->authority_level) == 3 ? 'selected' : '' }}>
                            Level 3
                        </option>

                    </select>
                    @error('authority_level')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">

                    <button type="submit" class="save-btn">
                        Save Changes
                    </button>

                    <a href="{{ route('admin.employees.index') }}" class="cancel-btn">
                        Cancel
                    </a>

                </div>

            </form>

            <!-- Delete Employee Form -->
            <div class="delete-section">

                <p>
                    Deleting this employee will permanently remove their account.
                </p>

                <form action="{{ route('admin.employees.destroy', $employee->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this employee? This action cannot be undone.');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete-btn">
                        Delete Employee
                    </button>

                </form>

            </div>

        </div>

    </div>

@endsection
