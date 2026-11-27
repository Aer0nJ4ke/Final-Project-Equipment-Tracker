<?php

namespace App\Http\Controllers;

use App\Models\UserAccount;
use App\Models\Equipment;
use App\Models\EquipmentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EquipmentCheckoutController extends Controller
{
    // Display Checkout Form
    public function index()
    {
        $employees = UserAccount::where('role', 'user')
            ->orderBy('name')
            ->get();

        $equipments = Equipment::where('available_quantity', '>', 0)
            ->orderBy('name')
            ->get();

        return view('checkout.index', compact(
            'employees',
            'equipments'
        ));
    }

    // Process Equipment Checkout
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:user_acount,id',
            'equipment_id' => 'required|exists:equipment,id',
            'quantity' => 'required|integer|min:1',
            'qr_code' => 'required|string',
        ]);

        $transaction = DB::transaction(function () use ($request) {

            $employee = UserAccount::where('role', 'user')
                ->findOrFail($request->employee_id);

            $equipment = Equipment::where('id', $request->equipment_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Verify employee QR code
            if (
                empty($employee->qr_code) ||
                !hash_equals($employee->qr_code, $request->qr_code)
            ) {
                throw ValidationException::withMessages([
                    'qr_code' => 'Invalid employee QR code.',
                ]);
            }

            // Check employee authority level
            if ($employee->authority_level < $equipment->authority_level) {
                throw ValidationException::withMessages([
                    'employee_id' => 'This employee does not have the required authority level to borrow this equipment.',
                ]);
            }

            // Check available quantity
            if ($request->quantity > $equipment->available_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Not enough equipment available.',
                ]);
            }

            // Deduct available equipment
            $equipment->decrement(
                'available_quantity',
                $request->quantity
            );

            // Save checkout transaction
            return EquipmentTransaction::create([
                'employee_id' => $employee->id,
                'equipment_id' => $equipment->id,
                'employee_name' => $employee->name,
                'employee_number' => $employee->employee_id,
                'equipment_name' => $equipment->name,
                'equipment_code' => $equipment->equipment_code,
                'quantity' => $request->quantity,
                'checked_out_at' => now(),
                'status' => 'borrowed',
            ]);
        });

        return redirect()
            ->route('admin.history.show', $transaction->id)
            ->with('success', 'Equipment checked out successfully!');
    }

    // Display Transaction History
    public function history(Request $request)
    {
        $transactions = EquipmentTransaction::query()

            // Search Employee and Equipment
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('employee_name', 'LIKE', "%{$search}%")
                        ->orWhere('employee_number', 'LIKE', "%{$search}%")
                        ->orWhere('equipment_name', 'LIKE', "%{$search}%")
                        ->orWhere('equipment_code', 'LIKE', "%{$search}%");
                });
            })

            // Filter by Status
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })

            // Filter by Start Date
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('checked_out_at', '>=', $request->from_date);
            })

            // Filter by End Date
            ->when($request->filled('to_date'), function ($query) use ($request) {
                $query->whereDate('checked_out_at', '<=', $request->to_date);
            })

            ->orderBy('checked_out_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('checkout.history', compact('transactions'));
    }

    // View Transaction Details
    public function showHistory($id)
    {
        $transaction = EquipmentTransaction::findOrFail($id);

        return view('checkout.show', compact('transaction'));
    }

    // Return Borrowed Equipment

    // Return Borrowed Equipment with QR Verification
    public function returnEquipment(Request $request, $id)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        DB::transaction(function () use ($request, $id) {

            $transaction = EquipmentTransaction::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaction->status !== 'borrowed') {
                throw ValidationException::withMessages([
                    'return' => 'This equipment has already been returned.',
                ]);
            }

            // Find the employee who borrowed the equipment
            $employee = UserAccount::where('role', 'user')
                ->findOrFail($transaction->employee_id);

            // Verify employee QR code
            if (
                empty($employee->qr_code) ||
                !hash_equals($employee->qr_code, $request->qr_code)
            ) {
                throw ValidationException::withMessages([
                    'qr_code' => 'Invalid QR code. This QR code does not belong to the employee who borrowed this equipment.',
                ]);
            }

            // Find equipment
            $equipment = Equipment::where('id', $transaction->equipment_id)
                ->lockForUpdate()
                ->first();

            if (!$equipment) {
                throw ValidationException::withMessages([
                    'return' => 'The equipment record could not be found.',
                ]);
            }

            // Restore available quantity
            $equipment->increment(
                'available_quantity',
                $transaction->quantity
            );

            // Update transaction
            $transaction->update([
                'status' => 'returned',
                'returned_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.history.show', $id)
            ->with('success', 'Equipment returned successfully!');
    }

    // Delete Completed Transaction
    public function deleteHistory($id)
    {
        $transaction = EquipmentTransaction::findOrFail($id);

        if ($transaction->status !== 'returned') {
            return redirect()
                ->route('admin.history')
                ->with('error', 'Only completed transactions can be deleted.');
        }

        $transaction->delete();

        return redirect()
            ->route('admin.history')
            ->with('success', 'Transaction deleted successfully!');
    }

    // Display Employee's Own Borrowing Status
    public function myStatus()
    {
        $transactions = EquipmentTransaction::where(
            'employee_id',
            auth()->id()
        )
            ->orderBy('checked_out_at', 'desc')
            ->paginate(10);

        return view('employees.my-status', compact('transactions'));
    }
}