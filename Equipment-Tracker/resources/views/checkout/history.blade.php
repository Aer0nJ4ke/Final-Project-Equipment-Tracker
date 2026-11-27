@extends('layouts.admin')

@section('title', 'Log History')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/checkout-history.css') }}">
@endsection

@section('content')

    <div class="history-container">

        <!-- Page Header -->
        <div class="history-header">

            <div>
                <h2>Log History</h2>
                <p>View and manage all equipment borrowing and returning transactions.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="back-btn">
                Back to Dashboard
            </a>

        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->has('return'))
            <div class="alert-error">
                {{ $errors->first('return') }}
            </div>
        @endif

        <div class="history-card">

            <!-- Search and Filters -->
            <form action="{{ route('admin.history') }}" method="GET" class="history-filters">

                <div class="filter-grid">

                    <div class="filter-group">
                        <label>Search</label>

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Employee ID, name, equipment...">
                    </div>

                    <div class="filter-group">
                        <label>Status</label>

                        <select name="status" onchange="this.form.submit()">
                            <option value="">All Status</option>

                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>
                                Borrowed
                            </option>

                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>
                                Returned
                            </option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>From Date</label>

                        <input type="date" name="from_date" value="{{ request('from_date') }}">
                    </div>

                    <div class="filter-group">
                        <label>To Date</label>

                        <input type="date" name="to_date" value="{{ request('to_date') }}">
                    </div>

                    <div class="filter-buttons">

                        <button type="submit" class="search-btn">
                            Search
                        </button>

                        <a href="{{ route('admin.history') }}" class="reset-btn">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

            <!-- Desktop History Table -->
            <div class="desktop-history">

                <table class="history-table">

                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Employee</th>
                            <th>Equipment</th>
                            <th>Quantity</th>
                            <th>Checkout Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transactions as $transaction)
                            <tr>

                                <td>
                                    TRX-{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}
                                </td>

                                <td>
                                    {{ $transaction->employee_number }}
                                </td>

                                <td>
                                    {{ $transaction->equipment_name }}
                                </td>

                                <td>
                                    {{ $transaction->quantity }}
                                </td>

                                <td>
                                    {{ $transaction->checked_out_at->format('M d, Y h:i A') }}
                                </td>

                                <td>
                                    <span
                                        class="status {{ $transaction->status === 'returned' ? 'returned' : 'borrowed' }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>

                                <td>

                                    <a href="{{ route('admin.history.show', $transaction->id) }}" class="view-btn">
                                        View
                                    </a>

                                    @if ($transaction->status === 'returned')
                                        <form action="{{ route('admin.history.delete', $transaction->id) }}" method="POST"
                                            style="display: inline;"
                                            onsubmit="return confirm('Are you sure you want to permanently delete this transaction?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">
                                                Delete
                                            </button>

                                        </form>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty-message">
                                    No transaction records found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Mobile History Cards -->
            <div class="mobile-history">

                @forelse($transactions as $transaction)
                    <div class="transaction-card">

                        <h3>{{ $transaction->equipment_name }}</h3>

                        <div class="transaction-id">
                            TRX-{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="transaction-info">
                            <span>Employee ID</span>
                            <strong>{{ $transaction->employee_number }}</strong>
                        </div>

                        <div class="transaction-info">
                            <span>Quantity</span>
                            <strong>{{ $transaction->quantity }}</strong>
                        </div>

                        <div class="transaction-info">
                            <span>Checkout Date</span>
                            <strong>
                                {{ $transaction->checked_out_at->format('M d, Y h:i A') }}
                            </strong>
                        </div>

                        <div class="transaction-info">
                            <span>Status</span>

                            <strong>
                                <span class="status {{ $transaction->status === 'returned' ? 'returned' : 'borrowed' }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </strong>
                        </div>

                        <div class="transaction-actions">

                            <a href="{{ route('admin.history.show', $transaction->id) }}" class="view-btn">
                                View
                            </a>

                            @if ($transaction->status === 'returned')
                                <form action="{{ route('admin.history.delete', $transaction->id) }}" 
                                    method="POST"
                                    class="history-delete-form"
                                    onsubmit="return confirm('Are you sure you want to permanently delete this transaction?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>
                            @endif

                        </div>

                    </div>

                @empty

                    <div class="empty-message">
                        No transaction records found.
                    </div>
                @endforelse

            </div>

            <!-- Pagination -->
            <div class="history-pagination">
                {{ $transactions->links() }}
            </div>

        </div>

    </div>

@endsection
