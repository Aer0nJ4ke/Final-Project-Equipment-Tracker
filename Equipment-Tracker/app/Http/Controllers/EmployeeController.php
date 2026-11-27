<?php

namespace App\Http\Controllers;

use App\Models\UserAccount;
use App\Mail\EmployeeQrCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use chillerlan\QRCode\QRCode as ChillerlanQRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    // Display Employee List
    public function index(Request $request)
    {
        $employees = UserAccount::where('role', 'user')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('employee_id', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('name', 'asc')
            ->get();

        return view('employees.index', compact('employees'));
    }

    // Display Employee Details
    public function show($id)
    {
        $employee = UserAccount::where('role', 'user')
            ->findOrFail($id);

        return view('employees.show', compact('employee'));
    }

    // Display Edit Employee Form
    public function edit($id)
    {
        $employee = UserAccount::where('role', 'user')
            ->findOrFail($id);

        return view('employees.edit', compact('employee'));
    }

    // Update Employee Information
    public function update(Request $request, $id)
    {
        $employee = UserAccount::where('role', 'user')
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_acount,email,' . $employee->id,
            'department' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'authority_level' => 'required|integer|min:1|max:3',
        ]);

        $employee->update([
            'name' => $request->name,
            'email' => $request->email,
            'department' => $request->department,
            'contact_number' => $request->contact_number,
            'authority_level' => $request->authority_level,
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee information updated successfully!');
    }

    // Delete Employee
    public function destroy($id)
    {
        $employee = UserAccount::where('role', 'user')
            ->findOrFail($id);

        // Delete the employee's QR code image
        if ($employee->qr_code) {
            $qrPath = 'qrcodes/' . $employee->qr_code . '.svg';

            Storage::disk('public')->delete($qrPath);
        }

        $employee->delete();

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee deleted successfully!');
    }

    // Display Register Employee Form
    public function create()
    {
        return view('employees.create');
    }

    // Register New Employee
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_acount,email',
            'department' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'authority_level' => 'required|integer|min:1|max:3',
            'password' => 'required|string|min:8',
        ]);

        // Generate a unique QR identifier
        $qrCode = Str::uuid()->toString();

        // Configure QR code generation using GD
        $options = new QROptions([
            'version'    => 5,
            'outputType' => ChillerlanQRCode::OUTPUT_IMAGE_PNG,
            'eccLevel'   => ChillerlanQRCode::ECC_H,
            'scale'      => 10,
        ]);

        // Generate QR code as PNG
        $qrImage = (new ChillerlanQRCode($options))->render($qrCode);

        // Remove the Base64 data URL prefix
        $qrImage = substr($qrImage, strpos($qrImage, ',') + 1);

        // Decode Base64 into actual PNG binary data
        $qrImage = base64_decode($qrImage);

        // Save the QR code image
        $qrPath = 'qrcodes/' . $qrCode . '.png';

        Storage::disk('public')->put($qrPath, $qrImage);

        // Save employee information
        $employee = UserAccount::create([
            'name' => $request->name,
            'email' => $request->email,
            'department' => $request->department,
            'contact_number' => $request->contact_number,
            'authority_level' => $request->authority_level,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'qr_code' => $qrCode,
        ]);

        // Email the QR code to the employee
        Mail::to($employee->email)->send(
            new EmployeeQrCodeMail($employee, $qrPath)
        );

        return redirect()
            ->route('admin.employees.create')
            ->with('success', 'Employee registered successfully! QR code sent to employee email.')
            ->with('qr_code', $qrCode);
    }
}
