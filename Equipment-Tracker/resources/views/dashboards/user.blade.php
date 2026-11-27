@extends('layouts.user')

@section('title', 'Employee Dashboard')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
@endsection

@section('content')

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1>Employee Dashboard</h1>
        <p>View equipment inventory and current borrowing records.</p>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">

        <div class="summary-card">
            <h3>Total Equipment</h3>
            <h2>{{ number_format($totalEquipment) }}</h2>
        </div>

        <div class="summary-card available">
            <h3>Available Equipment</h3>
            <h2>{{ number_format($availableUnits) }}</h2>
        </div>

        <div class="summary-card categories">
            <h3>Equipment Categories</h3>
            <h2>{{ number_format($equipmentCategories) }}</h2>
        </div>

        <div class="summary-card borrowed">
            <h3>Borrowed Equipment</h3>
            <h2>{{ number_format($borrowedUnits) }}</h2>
        </div>

    </div>

    <!-- Equipment Inventory -->
    <div class="inventory-container">

        <div class="inventory-header">

            <h2>Equipment Inventory</h2>

            <form method="GET" action="{{ route('dashboard') }}" class="filter-form">

                <select name="category" onchange="this.form.submit()">
                    <option value="">All Categories</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category }}" {{ $selectedCategory == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>

            </form>

        </div>

        <!-- Equipment List -->
        <div class="equipment-list">

            @forelse($equipments as $equipment)

                @php
                    $transactions = $borrowedTransactions->where('equipment_id', $equipment->id);

                    $borrowedQuantity = $transactions->sum('quantity');
                @endphp

                <details class="equipment-item">

                    <!-- Equipment Information -->
                    <summary class="equipment-main" style="list-style: none; cursor: pointer;">

                        <div>
                            <div class="equipment-name">
                                {{ $equipment->name }}
                            </div>

                            <div class="equipment-code">
                                {{ $equipment->equipment_code }}
                            </div>
                        </div>

                        <div>
                            <div class="equipment-category">
                                {{ $equipment->category }}
                            </div>

                            @if ($equipment->available_quantity <= 0)
                                <span class="availability-badge badge-unavailable">
                                    Unavailable
                                </span>
                            @elseif($equipment->available_quantity <= 3)
                                <span class="availability-badge badge-limited">
                                    Limited Stock
                                </span>
                            @else
                                <span class="availability-badge badge-available">
                                    Available
                                </span>
                            @endif
                        </div>

                        <div class="quantity-info">

                            <div class="quantity-box">
                                <span class="quantity-label">Total</span>
                                <span class="quantity-value">
                                    {{ $equipment->total_quantity }}
                                </span>
                            </div>

                            <div class="quantity-box">
                                <span class="quantity-label">Available</span>
                                <span class="quantity-value">
                                    {{ $equipment->available_quantity }}
                                </span>
                            </div>

                            <div class="quantity-box">
                                <span class="quantity-label">Borrowed</span>
                                <span class="quantity-value">
                                    {{ $borrowedQuantity }}
                                </span>
                            </div>

                        </div>

                        <div class="equipment-action">
                            <span class="details-button">
                                View Details ↓
                            </span>
                        </div>

                    </summary>

                    <!-- Borrower Details -->
                    <div class="borrower-details">

                        <h4>Current Borrowers</h4>

                        @forelse($transactions as $transaction)
                            <div class="borrower-list">

                                <div class="borrower-item">

                                    <div>
                                        <div class="borrower-name">
                                            {{ $transaction->employee_name }}
                                        </div>

                                        <div class="borrower-info">
                                            Employee ID:
                                            {{ $transaction->employee_number }}
                                            <br>

                                            Quantity Borrowed:
                                            {{ $transaction->quantity }}
                                            <br>

                                            Borrowed:
                                            {{ $transaction->checked_out_at->format('M d, Y - h:i A') }}
                                        </div>
                                    </div>

                                    <span class="borrower-status">
                                        Borrowed
                                    </span>

                                </div>

                            </div>

                        @empty

                            <p class="no-records">
                                No employees are currently borrowing this equipment.
                            </p>
                        @endforelse

                    </div>

                </details>

            @empty

                <div class="empty-message">
                    No equipment found in this category.
                </div>

            @endforelse

        </div>

    </div>

@endsection
