<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EquipmentCheckoutController;

// Employee Login
Route::get('/', [LoginController::class, 'userLogin'])
    ->name('login');

Route::post('/custom-login', [LoginController::class, 'authenticateUser'])
    ->name('login.submit');

// Admin Login
Route::get('/admin/login', [LoginController::class, 'adminLogin'])
    ->name('admin.login');

Route::post('/admin/login', [LoginController::class, 'authenticateAdmin'])
    ->name('admin.login.submit');

// Employee Routes
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'user'])
        ->name('dashboard');

    Route::get('/my-status', [EquipmentCheckoutController::class, 'myStatus'])
        ->name('user.status');

});

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {

    // Admin Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

    // Equipment
    Route::get('/admin/equipments', [EquipmentController::class, 'index'])
        ->name('admin.equipments');

    Route::get('/admin/equipments/create', [EquipmentController::class, 'create'])
        ->name('admin.equipments.create');

    Route::post('/admin/equipments', [EquipmentController::class, 'store'])
        ->name('admin.equipments.store');

    Route::get('/admin/equipments/{id}/edit', [EquipmentController::class, 'edit'])
        ->whereNumber('id')
        ->name('admin.equipments.edit');

    Route::put('/admin/equipments/{id}', [EquipmentController::class, 'update'])
        ->whereNumber('id')
        ->name('admin.equipments.update');

    Route::delete('/admin/equipments/{id}', [EquipmentController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.equipments.destroy');

    // Employees
    Route::get('/admin/employees', [EmployeeController::class, 'index'])
        ->name('admin.employees.index');

    Route::get('/admin/employees/{id}', [EmployeeController::class, 'show'])
        ->whereNumber('id')
        ->name('admin.employees.show');

    Route::get('/admin/employees/{id}/edit', [EmployeeController::class, 'edit'])
        ->whereNumber('id')
        ->name('admin.employees.edit');

    Route::put('/admin/employees/{id}', [EmployeeController::class, 'update'])
        ->whereNumber('id')
        ->name('admin.employees.update');

    Route::delete('/admin/employees/{id}', [EmployeeController::class, 'destroy'])
        ->whereNumber('id')
        ->name('admin.employees.destroy');

    Route::get('/admin/employees/create', [EmployeeController::class, 'create'])
        ->name('admin.employees.create');

    Route::post('/admin/employees', [EmployeeController::class, 'store'])
        ->name('admin.employees.store');

    // Checkout
    Route::get('/admin/checkout', [EquipmentCheckoutController::class, 'index'])
        ->name('admin.checkout');

    Route::post('/admin/checkout', [EquipmentCheckoutController::class, 'store'])
        ->name('admin.checkout.store');

    // Log History
    Route::get('/admin/history', [EquipmentCheckoutController::class, 'history'])
        ->name('admin.history');

    Route::get('/admin/history/{id}', [EquipmentCheckoutController::class, 'showHistory'])
        ->whereNumber('id')
        ->name('admin.history.show');

    Route::post('/admin/history/{id}/return', [EquipmentCheckoutController::class, 'returnEquipment'])
        ->whereNumber('id')
        ->name('admin.history.return');

    Route::delete('/admin/history/{id}', [EquipmentCheckoutController::class, 'deleteHistory'])
        ->whereNumber('id')
        ->name('admin.history.delete');

    // Admin List
    Route::get('/admin/admins', [AdminController::class, 'index'])
        ->name('admin.list');

    Route::get('/admin/admins/create', [AdminController::class, 'create'])
        ->name('admin.create');

    Route::post('/admin/admins', [AdminController::class, 'store'])
        ->name('admin.store');

});

// Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');