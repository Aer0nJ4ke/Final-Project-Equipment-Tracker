@extends('layouts.admin')

@section('title', 'Transaction Details')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endsection

@section('content')

    <div class="details-container">

        <div class="details-header">
            <h2>Transaction Details</h2>
            <p>View complete information about this equipment transaction.</p>
        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('qr_code'))
            <div class="alert-error">
                {{ $errors->first('qr_code') }}
            </div>
        @endif

        @if ($errors->has('return'))
            <div class="alert-error">
                {{ $errors->first('return') }}
            </div>
        @endif

        <!-- Employee Information -->
        <div class="details-card">

            <h3>Employee Information</h3>

            <div class="details-grid">

                <div class="detail-item">
                    <label>Employee ID</label>
                    <p>{{ $transaction->employee_number }}</p>
                </div>

                <div class="detail-item">
                    <label>Employee Name</label>
                    <p>{{ $transaction->employee_name }}</p>
                </div>

            </div>

        </div>

        <!-- Equipment Information -->
        <div class="details-card">

            <h3>Equipment Information</h3>

            <div class="details-grid">

                <div class="detail-item">
                    <label>Equipment Code</label>
                    <p>{{ $transaction->equipment_code }}</p>
                </div>

                <div class="detail-item">
                    <label>Equipment Name</label>
                    <p>{{ $transaction->equipment_name }}</p>
                </div>

                <div class="detail-item">
                    <label>Quantity Borrowed</label>
                    <p>{{ $transaction->quantity }}</p>
                </div>

            </div>

        </div>

        <!-- Transaction Information -->
        <div class="details-card">

            <h3>Transaction Information</h3>

            <div class="details-grid">

                <div class="detail-item">
                    <label>Transaction ID</label>
                    <p>TRX-{{ str_pad($transaction->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="detail-item">
                    <label>Status</label>

                    <p>
                        <span class="status {{ $transaction->status === 'returned' ? 'returned' : 'borrowed' }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </p>
                </div>

                <div class="detail-item">
                    <label>Checkout Date and Time</label>
                    <p>{{ $transaction->checked_out_at->format('F d, Y - h:i A') }}</p>
                </div>

                <div class="detail-item">
                    <label>Return Date and Time</label>

                    <p>
                        {{ $transaction->returned_at ? $transaction->returned_at->format('F d, Y - h:i A') : 'Not yet returned' }}
                    </p>
                </div>

            </div>

        </div>

        <!-- Actions -->
        <div class="details-actions">

            <a href="{{ route('admin.history') }}" class="back-btn">
                Back to History
            </a>

            @if ($transaction->status === 'borrowed')
                <button type="button" id="openReturnScanner" class="return-btn">
                    Confirm Return
                </button>

                <form action="{{ route('admin.history.return', $transaction->id) }}" method="POST" id="returnForm">
                    @csrf
                    <input type="hidden" name="qr_code" id="returnQrCode">
                </form>
            @endif

        </div>

        <!-- Return Verification Form -->
        @if ($transaction->status === 'borrowed')
            <form action="{{ route('admin.history.return', $transaction->id) }}" method="POST" id="returnForm"
                class="return-form" style="margin-top: 15px;">

                @csrf

                <input type="hidden" name="qr_code" id="returnQrCode">

            </form>
        @endif

    </div>

    <!-- QR Scanner Modal -->
    @if ($transaction->status === 'borrowed')
        <div id="returnScannerModal" class="scanner-modal">

            <div class="scanner-content">

                <h3>Employee QR Verification</h3>

                <p>
                    Scan the QR code of {{ $transaction->employee_name }}
                    ({{ $transaction->employee_number }}).
                </p>

                <div id="returnReader"></div>

                <p id="returnScannerStatus">
                    Waiting for camera...
                </p>

                <button type="button" id="closeReturnScanner" class="close-scanner">

                    Cancel Scanning

                </button>

            </div>

        </div>
    @endif

    <!-- QR Scanner Library -->
    @if ($transaction->status === 'borrowed')
        <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

        <script>
            const openReturnScanner = document.getElementById('openReturnScanner');
            const closeReturnScanner = document.getElementById('closeReturnScanner');
            const returnScannerModal = document.getElementById('returnScannerModal');
            const returnScannerStatus = document.getElementById('returnScannerStatus');

            const returnQrCode = document.getElementById('returnQrCode');
            const confirmReturn = document.getElementById('confirmReturn');

            let returnScanner = null;
            let returnScannerRunning = false;
            let returnScanCompleted = false;

            // Open scanner
            openReturnScanner.addEventListener('click', async function() {

                if (typeof Html5Qrcode === 'undefined') {
                    alert('QR scanner library could not load. Check your internet connection.');
                    return;
                }

                returnScannerModal.style.display = 'flex';
                returnScannerStatus.textContent = 'Starting camera...';

                returnScanCompleted = false;

                returnScanner = new Html5Qrcode('returnReader');

                try {

                    await returnScanner.start({
                            facingMode: 'environment'
                        }, {
                            fps: 10,
                            qrbox: {
                                width: 250,
                                height: 250
                            }
                        },

                        async function(decodedText) {

                                if (returnScanCompleted) return;

                                returnScanCompleted = true;

                                returnScannerStatus.textContent = 'QR code scanned successfully!';

                                returnQrCode.value = decodedText;

                                try {

                                    if (returnScannerRunning) {
                                        await returnScanner.stop();
                                        returnScannerRunning = false;
                                    }

                                    returnScannerModal.style.display = 'none';

                                    if (confirm(
                                            'Employee QR code scanned. Are you sure you want to return this equipment?'
                                        )) {
                                        document.getElementById('returnForm').submit();
                                    } else {
                                        returnQrCode.value = '';
                                        returnScanCompleted = false;
                                    }

                                } catch (error) {

                                    returnScanCompleted = false;
                                    returnQrCode.value = '';

                                    alert('Unable to stop the camera. Please try again.');

                                }

                            },

                            function() {
                                // Ignore unsuccessful scan attempts.
                            }
                    );

                    returnScannerRunning = true;
                    returnScannerStatus.textContent = 'Camera ready. Scan the employee QR code.';

                } catch (error) {

                    returnScannerModal.style.display = 'none';

                    alert('Unable to access camera. Please allow camera permission.');

                }

            });

            // Cancel scanner
            closeReturnScanner.addEventListener('click', async function() {

                if (returnScanner && returnScannerRunning) {

                    try {
                        await returnScanner.stop();
                        returnScannerRunning = false;
                    } catch (error) {
                        console.error(error);
                    }

                }

                returnScannerModal.style.display = 'none';

            });

            // Confirm return
            document.getElementById('returnForm').addEventListener('submit', function(event) {

                if (!returnQrCode.value) {
                    event.preventDefault();
                    alert('Please scan the employee QR code first.');
                    return;
                }

                if (!confirm('Are you sure this equipment has been returned?')) {
                    event.preventDefault();
                }

            });
        </script>
    @endif

@endsection
