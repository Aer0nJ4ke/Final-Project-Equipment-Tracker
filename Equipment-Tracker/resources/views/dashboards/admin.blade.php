@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-heading', 'Admin Dashboard')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endsection

@section('content') 

    <!-- Equipment Category Filter -->
    <div class="equipment-filter">

        <form method="GET" action="{{ route('admin.dashboard') }}">

            <label for="category" style="font-weight: bold;">
                Filter Equipment:
            </label>

            <select name="category" id="category" onchange="this.form.submit()">

                <option value="">All Categories</option>

                @foreach ($categories as $category)
                    <option value="{{ $category }}" {{ $selectedCategory == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach

            </select>

        </form>

    </div>

    <!-- Dashboard Summary Cards -->
    <div class="dashboard-cards">

        <div class="summary-card">
            <h4>Total Equipment</h4>
            <h2>{{ $totalEquipment }}</h2>
        </div>

        <div class="summary-card">
            <h4>Available Units</h4>
            <h2>{{ $availableUnits }}</h2>
        </div>

        <div class="summary-card">
            <h4>Borrowed Units</h4>
            <h2>{{ $borrowedUnits }}</h2>
        </div>

        <div class="summary-card">
            <h4>Equipment Categories</h4>
            <h2>{{ $equipmentCategories }}</h2>
        </div>

    </div>

    <!-- Equipment Inventory -->
    <div class="inventory-container">

        <div class="inventory-header">

            <div>
                <h2>Equipment Inventory</h2>
                <p>View and manage registered equipment.</p>
            </div>

            <!-- Dashboard Action Buttons -->
            <div class="inventory-actions">

                <a href="{{ route('admin.equipments.create') }}" class="add-equipment">
                    + Add Equipment
                </a>

                <a href="{{ route('admin.checkout') }}" class="checkout-equipment">
                    Checkout Equipment
                </a>

                <a href="{{ route('admin.history') }}" class="log-history">
                    Log History
                </a>

            </div>

        </div>

        <!-- Desktop Equipment Table -->
        <div class="desktop-inventory">

            <table>

                <thead>
                    <tr>
                        <th>Equipment ID</th>
                        <th>Equipment Name</th>
                        <th>Category</th>
                        <th>Authority Level</th>
                        <th>Total Quantity</th>
                        <th>Available</th>
                        <th>Borrowed</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($equipments as $equipment)
                        <tr>

                            <td>{{ $equipment->equipment_code }}</td>

                            <td>{{ $equipment->name }}</td>

                            <td>{{ $equipment->category }}</td>

                            <td>Level {{ $equipment->authority_level }}</td>

                            <td>{{ $equipment->total_quantity }}</td>

                            <td>{{ $equipment->available_quantity }}</td>

                            <td>
                                {{ $equipment->total_quantity - $equipment->available_quantity }}
                            </td>

                            <td class="action-cell">

                                <a href="{{ route('admin.equipments.edit', $equipment->id) }}" class="edit-button">
                                    Edit
                                </a>

                                <form action="{{ route('admin.equipments.destroy', $equipment->id) }}" method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Are you sure you want to delete this equipment?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-button">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" style="padding: 20px; text-align: center;">
                                No equipment registered yet.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Mobile Equipment Cards -->
        <div class="mobile-inventory">

            @forelse($equipments as $equipment)
                <div class="equipment-card">

                    <h3>{{ $equipment->name }}</h3>

                    <div class="equipment-code">
                        {{ $equipment->equipment_code }}
                    </div>

                    <div class="equipment-category">
                        {{ $equipment->category }}
                    </div>

                    <div class="equipment-authority">
                        Authority Level: {{ $equipment->authority_level }}
                    </div>

                    <div class="equipment-stats">

                        <div class="equipment-stat">
                            <span>Total</span>
                            <strong>{{ $equipment->total_quantity }}</strong>
                        </div>

                        <div class="equipment-stat">
                            <span>Available</span>
                            <strong>{{ $equipment->available_quantity }}</strong>
                        </div>

                        <div class="equipment-stat">
                            <span>Borrowed</span>
                            <strong>
                                {{ $equipment->total_quantity - $equipment->available_quantity }}
                            </strong>
                        </div>

                    </div>

                    <div class="equipment-card-actions">

                        <a href="{{ route('admin.equipments.edit', $equipment->id) }}" class="edit-button">
                            Edit
                        </a>

                        <form action="{{ route('admin.equipments.destroy', $equipment->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this equipment?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-button">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div style="padding: 20px; text-align: center;">
                    No equipment registered yet.
                </div>
            @endforelse

        </div>

    </div>

@endsection
