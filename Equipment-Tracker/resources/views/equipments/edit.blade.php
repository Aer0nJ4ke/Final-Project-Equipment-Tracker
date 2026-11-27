@extends('layouts.admin')

@section('title', 'Edit Equipment')

@section('page-heading', 'Edit Equipment')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/equipment.css') }}">
@endsection

@section('content')

    <div class="page-header" style="text-align: center;">
        <h1>Edit Equipment</h1>
        <p>Update the equipment information below.</p>
    </div>

    <div class="equipment-edit-container">

        <form method="POST" action="{{ route('admin.equipments.update', $equipment->id) }}">

            @csrf
            @method('PUT')

            <div class="equipment-edit-group">
                <label>Equipment ID</label>
                <input type="text" value="{{ $equipment->equipment_code }}" disabled>
            </div>

            <div class="equipment-edit-group">
                <label>Equipment Name</label>
                <input type="text" name="name" value="{{ old('name', $equipment->name) }}" required>
            </div>

            <div class="equipment-edit-group">
                <label>Category</label>
                <select name="category" required>

                    @php
                        $categories = [
                            'Computer Equipment',
                            'Computer Accessories',
                            'Networking Equipment',
                            'Audio-Visual Equipment',
                            'Office Equipment',
                            'Furniture',
                            'Laboratory Equipment',
                            'Other',
                        ];
                    @endphp

                    @if (!in_array($equipment->category, $categories))
                        <option value="{{ $equipment->category }}" selected>
                            {{ $equipment->category }}
                        </option>
                    @endif

                    @foreach ($categories as $category)
                        <option value="{{ $category }}"
                            {{ old('category', $equipment->category) == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="equipment-edit-group">
                <label>Required Authority Level</label>
                <select name="authority_level" required>

                    @for ($level = 1; $level <= 3; $level++)
                        <option value="{{ $level }}"
                            {{ old('authority_level', $equipment->authority_level) == $level ? 'selected' : '' }}>
                            Level {{ $level }}
                        </option>
                    @endfor

                </select>
            </div>

            <div class="equipment-edit-group">
                <label>Total Quantity</label>
                <input type="number" value="{{ $equipment->total_quantity }}" disabled>
            </div>

            <div class="equipment-edit-actions">
                <button type="submit" class="equipment-save-btn">
                    Save Changes
                </button>

                <a href="{{ route('admin.dashboard') }}" class="equipment-cancel-btn">
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection
