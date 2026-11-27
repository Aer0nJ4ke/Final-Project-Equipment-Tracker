@extends('layouts.admin')

@section('title', 'Checkout Equipment')

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endsection

@section('content')

    <div class="checkout-container">

        <div class="checkout-header">
            <h2>Checkout Equipment</h2>
            <p>Assign equipment to an employee and record the transaction.</p>
        </div>

        <div class="checkout-card">

            <h3>Checkout Information</h3>

            <div class="checkout-info">
                Scan the selected employee's QR code to verify their identity before completing checkout.
            </div>

            @if ($errors->has('qr_code'))
                <div class="qr-error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    QR Verification Failed: {{ $errors->first('qr_code') }}
                </div>
            @endif

            <form id="checkoutForm" action="{{ route('admin.checkout.store') }}" method="POST">

                @csrf

                <!-- Select Employee -->
                <div class="form-group">
                    <label for="employee_id">Select Employee</label>

                    <select name="employee_id" id="employee_id" required>
                        <option value="">-- Select Employee --</option>

                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->employee_id }} - {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('employee_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Select Equipment -->
                <div class="form-group">
                    <label for="equipment_id">Select Equipment</label>

                    <select name="equipment_id" id="equipment_id" required>
                        <option value="">-- Select Equipment --</option>

                        @foreach ($equipments as $equipment)
                            <option value="{{ $equipment->id }}"
                                {{ old('equipment_id') == $equipment->id ? 'selected' : '' }}>
                                {{ $equipment->equipment_code }} -
                                {{ $equipment->name }}
                                (Available: {{ $equipment->available_quantity }})
                            </option>
                        @endforeach
                    </select>

                    @error('equipment_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Quantity -->
                <div class="form-group">
                    <label for="quantity">Quantity</label>

                    <input type="number" name="quantity" id="quantity" min="1" value="{{ old('quantity', 1) }}"
                        required>

                    @error('quantity')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Hidden QR Code -->
                <input type="hidden" name="qr_code" id="qr_code">

                <!-- Buttons -->
                <div class="checkout-actions">

                    <button type="button" id="openScanner" class="checkout-btn">
                        Confirm Checkout
                    </button>

                    <a href="{{ route('admin.dashboard') }}" class="cancel-btn">
                        Cancel
                    </a>

                </div>

            </form>

        </div>
    </div>

    <!-- QR Scanner Modal -->
    <div id="scannerModal" class="scanner-modal">

        <div class="scanner-content">

            <h3>Employee QR Scanner</h3>

            <p>Position the employee's QR code in front of your camera.</p>

            <div id="reader"></div>

            <p id="scannerStatus"></p>

            <button type="button" id="closeScanner" class="close-scanner">
                Cancel Scanning
            </button>

        </div>

    </div>

    <!-- QR Scanner Library -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <script>
        const openScanner = document.getElementById('openScanner');
        const closeScanner = document.getElementById('closeScanner');
        const scannerModal = document.getElementById('scannerModal');
        const scannerStatus = document.getElementById('scannerStatus');

        const checkoutForm = document.getElementById('checkoutForm');

        let html5QrCode = null;
        let scannerRunning = false;
        let scanCompleted = false;

        // Open QR Scanner
        openScanner.addEventListener('click', async function() {

            const employee = document.getElementById('employee_id').value;
            const equipment = document.getElementById('equipment_id').value;
            const quantity = document.getElementById('quantity').value;

            if (!employee || !equipment || !quantity || Number(quantity) < 1) {
                alert('Please select an employee, equipment, and valid quantity.');
                return;
            }

            if (typeof Html5Qrcode === 'undefined') {
                alert('QR scanner library could not load. Check your internet connection.');
                return;
            }

            scannerModal.style.display = 'flex';
            scannerStatus.textContent = 'Starting camera...';

            scanCompleted = false;

            html5QrCode = new Html5Qrcode("reader");

            try {
                await html5QrCode.start({
                        facingMode: "user"
                    }, {
                        fps: 10,
                        qrbox: {
                            width: 250,
                            height: 250
                        }
                    },

                    async function(decodedText) {

                            if (scanCompleted) return;

                            scanCompleted = true;

                            document.getElementById('qr_code').value = decodedText;

                            scannerStatus.textContent = 'QR code scanned! Processing checkout...';

                            try {
                                if (scannerRunning) {
                                    await html5QrCode.stop();
                                    scannerRunning = false;
                                }

                                scannerModal.style.display = 'none';

                                checkoutForm.submit();

                            } catch (error) {
                                scanCompleted = false;
                                alert('Unable to stop the camera. Please try again.');
                            }

                        },

                        function() {
                            // Ignore unsuccessful scan attempts.
                        });

                scannerRunning = true;
                scannerStatus.textContent = 'Camera ready. Scan the employee QR code.';

            } catch (error) {
                scannerModal.style.display = 'none';

                alert('Unable to access camera. Please allow camera permission and try again.');
            }

        });

        // Close Scanner
        closeScanner.addEventListener('click', async function() {

            if (html5QrCode && scannerRunning) {
                try {
                    await html5QrCode.stop();
                    scannerRunning = false;
                } catch (error) {
                    console.error(error);
                }
            }

            scannerModal.style.display = 'none';
        });
    </script>

@endsection
