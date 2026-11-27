@extends('layouts.admin')

@section('title', 'Register Equipment')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/equipment.css') }}">
@endsection

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div style="text-align: center; margin-bottom: 25px;">
            <h2>Register Equipment</h2>
            <p>Add new equipment to the E-Tracker inventory.</p>
        </div>
    </div>

    <!-- Registration Form -->
    <div class="form-container">

        <h2 class="form-heading">Equipment Information</h2>

        @if ($errors->any())
            <div class="error-message">
                Please check the information you entered.
            </div>
        @endif

        <form method="POST" action="{{ route('admin.equipments.store') }}">

            @csrf

            <!-- Equipment Name -->
            <div class="form-group">
                <label>Equipment Name</label>

                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter equipment name" required>

                @error('name')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Equipment Category -->
            <div class="form-group">
                <label>Equipment Category</label>

                <select name="category" required>
                    <option value="">Select Category</option>

                    <option value="Computer Equipment" {{ old('category') == 'Computer Equipment' ? 'selected' : '' }}>
                        Computer Equipment
                    </option>

                    <option value="Computer Accessories" {{ old('category') == 'Computer Accessories' ? 'selected' : '' }}>
                        Computer Accessories
                    </option>

                    <option value="Networking Equipment" {{ old('category') == 'Networking Equipment' ? 'selected' : '' }}>
                        Networking Equipment
                    </option>

                    <option value="Audio-Visual Equipment"
                        {{ old('category') == 'Audio-Visual Equipment' ? 'selected' : '' }}>
                        Audio-Visual Equipment
                    </option>

                    <option value="Office Equipment" {{ old('category') == 'Office Equipment' ? 'selected' : '' }}>
                        Office Equipment
                    </option>

                    <option value="Furniture" {{ old('category') == 'Furniture' ? 'selected' : '' }}>
                        Furniture
                    </option>

                    <option value="Laboratory Equipment" {{ old('category') == 'Laboratory Equipment' ? 'selected' : '' }}>
                        Laboratory Equipment
                    </option>

                    <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>
                        Other
                    </option>
                </select>

                @error('category')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Authority Level -->
            <div class="form-group">
                <label>Required Authority Level</label>

                <select name="authority_level" required>
                    <option value="">Select Authority Level</option>

                    <option value="1" {{ old('authority_level') == '1' ? 'selected' : '' }}>
                        Level 1
                    </option>

                    <option value="2" {{ old('authority_level') == '2' ? 'selected' : '' }}>
                        Level 2
                    </option>

                    <option value="3" {{ old('authority_level') == '3' ? 'selected' : '' }}>
                        Level 3
                    </option>
                </select>

                @error('authority_level')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Total Quantity -->
            <div class="form-group">
                <label>Total Quantity</label>

                <input type="number" name="quantity" value="{{ old('quantity') }}" min="1"
                    placeholder="Enter equipment quantity" required>

                @error('quantity')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <hr class="form-divider">

            <!-- Buttons -->
            <div class="form-actions">

                <a href="{{ route('admin.dashboard') }}" class="btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn-register">
                    Register Equipment
                </button>

            </div>

        </form>

    </div>

@endsection
