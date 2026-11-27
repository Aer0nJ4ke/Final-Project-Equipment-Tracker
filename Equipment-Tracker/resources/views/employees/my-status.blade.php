@extends('layouts.user')

@section('title', 'My Status')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/my-status.css') }}">
@endsection

@section('content')

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h1>My Status</h1>
            <p>View your equipment borrowing and return records.</p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-button">
            ← Back to Dashboard
        </a>

    </div>

    <!-- Transaction List -->
    <div class="status-container">

        <div class="status-heading">
            <h2>My Borrowing Records</h2>
        </div>

        <div class="transaction-list">

            @forelse($transactions as $transaction)
                <div class="transaction-item">

                    <!-- Equipment Information -->
                    <div>
                        <div class="equipment-name">
                            {{ $transaction->equipment_name }}
                        </div>

                        <div class="equipment-code">
                            {{ $transaction->equipment_code }}
                        </div>
                    </div>

                    <!-- Transaction Information -->
                    <div class="transaction-info">

                        <div class="info-group">
                            <span class="info-label">Quantity</span>
                            <span class="info-value">
                                {{ $transaction->quantity }}
                            </span>
                        </div>

                        <div class="info-group">
                            <span class="info-label">Date Borrowed</span>
                            <span class="info-value">
                                {{ $transaction->checked_out_at->format('M d, Y') }}
                            </span>
                            <span class="info-label">
                                {{ $transaction->checked_out_at->format('h:i A') }}
                            </span>
                        </div>

                        <div class="info-group">
                            <span class="info-label">Date Returned</span>
                            <span class="info-value">
                                {{ $transaction->returned_at ? $transaction->returned_at->format('M d, Y') : 'Not returned' }}
                            </span>
                        </div>

                    </div>

                    <!-- Status -->
                    <div>
                        <span
                            class="status-badge
                        {{ $transaction->status === 'borrowed' ? 'status-borrowed' : 'status-returned' }}">

                            {{ ucfirst($transaction->status) }}

                        </span>
                    </div>

                </div>

            @empty

                <div class="empty-message">
                    <p>You don't have any borrowing records yet.</p>
                </div>
            @endforelse

        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            {{ $transactions->links() }}
        </div>

    </div>

@endsection
