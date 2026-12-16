
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Business\CarRecordController;
use App\Http\Controllers\Business\ClientController;
use App\Http\Controllers\Business\VehicleController;
use App\Http\Controllers\Business\InvoiceController;
use App\Http\Controllers\Business\UserController;
use App\Http\Controllers\Business\MailController;
use App\Http\Controllers\Business\AuthController;

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Home
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    // =====================================================
    // VEHICLES
    // =====================================================

    Route::get('/vehicles', [VehicleController::class, 'index'])
        ->middleware('permission:vehicles.view')
        ->name('vehicles.index');

    Route::get('/vehicles/create', [VehicleController::class, 'create'])
        ->middleware('permission:vehicles.create')
        ->name('vehicles.create');

    Route::post('/vehicles', [VehicleController::class, 'store'])
        ->middleware('permission:vehicles.create')
        ->name('vehicles.store');

    Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])
        ->middleware('permission:vehicles.view')
        ->name('vehicles.show');

    Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])
        ->middleware('permission:vehicles.edit')
        ->name('vehicles.edit');

    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])
        ->middleware('permission:vehicles.edit')
        ->name('vehicles.update');

    Route::patch('/vehicles/{vehicle}', [VehicleController::class, 'update'])
        ->middleware('permission:vehicles.edit');

    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])
        ->middleware('permission:vehicles.delete')
        ->name('vehicles.destroy');


    // =====================================================
    // USERS
    // Authorization remains in UserController
    // =====================================================

    Route::resource('users', UserController::class)
        ->except(['destroy']);

    Route::patch('/users/{id}/status', [UserController::class, 'updateStatus'])
        ->name('users.status.update');

    Route::get('/users/{id}/permissions', [UserController::class, 'editPermissions'])
        ->name('users.permissions.edit');

    Route::put('/users/{id}/permissions', [UserController::class, 'updatePermissions'])
        ->name('users.permissions.update');

    // Own user profile
    Route::get('/my-profile', function () {
        return redirect()->route('users.show', Auth::user()->user_id);
    })->name('profile');


    // =====================================================
    // CLIENTS
    // =====================================================

    Route::get('/clients', [ClientController::class, 'index'])
        ->middleware('permission:clients.view')
        ->name('clients.index');

    Route::get('/clients/create', [ClientController::class, 'create'])
        ->middleware('permission:clients.create')
        ->name('clients.create');

    Route::post('/clients', [ClientController::class, 'store'])
        ->middleware('permission:clients.create')
        ->name('clients.store');

    Route::get('/clients/{client}', [ClientController::class, 'show'])
        ->middleware('permission:clients.view')
        ->name('clients.show');

    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])
        ->middleware('permission:clients.edit')
        ->name('clients.edit');

    Route::put('/clients/{client}', [ClientController::class, 'update'])
        ->middleware('permission:clients.edit')
        ->name('clients.update');

    Route::patch('/clients/{client}', [ClientController::class, 'update'])
        ->middleware('permission:clients.edit');

    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])
        ->middleware('permission:clients.delete')
        ->name('clients.destroy');


    // =====================================================
    // CAR RECORDS
    // =====================================================

    Route::get('/carrecords', [CarRecordController::class, 'index'])
        ->middleware('permission:car_records.view')
        ->name('carrecords.index');

    Route::get('/carrecords/create', [CarRecordController::class, 'create'])
        ->middleware('permission:car_records.create')
        ->name('carrecords.create');

    Route::post('/carrecords', [CarRecordController::class, 'store'])
        ->middleware('permission:car_records.create')
        ->name('carrecords.store');

    Route::get('/carrecords/{carrecord}', [CarRecordController::class, 'show'])
        ->middleware('permission:car_records.view')
        ->name('carrecords.show');

    Route::get('/carrecords/{carrecord}/edit', [CarRecordController::class, 'edit'])
        ->middleware('permission:car_records.edit')
        ->name('carrecords.edit');

    Route::put('/carrecords/{carrecord}', [CarRecordController::class, 'update'])
        ->middleware('permission:car_records.edit')
        ->name('carrecords.update');

    Route::patch('/carrecords/{carrecord}', [CarRecordController::class, 'update'])
        ->middleware('permission:car_records.edit');

    Route::delete('/carrecords/{carrecord}', [CarRecordController::class, 'destroy'])
        ->middleware('permission:car_records.delete')
        ->name('carrecords.destroy');

    // Update car record status
    Route::patch(
        '/carrecords/{record_id}/status',
        [CarRecordController::class, 'updateStatus']
    )
        ->middleware('permission:car_records.edit')
        ->name('carrecords.status.update');


    // =====================================================
    // INVOICES
    // =====================================================

    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->middleware('permission:invoices.view')
        ->name('invoices.index');

    Route::get('/invoices/create', [InvoiceController::class, 'create'])
        ->middleware('permission:invoices.create')
        ->name('invoices.create');

    Route::post('/invoices', [InvoiceController::class, 'store'])
        ->middleware('permission:invoices.create')
        ->name('invoices.store');

    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])
        ->middleware('permission:invoices.view')
        ->name('invoices.show');

    // Get vehicles by client during invoice creation
    Route::get('/clients/{clientId}/vehicles', [InvoiceController::class, 'getVehiclesByClient'])
        ->middleware('permission:invoices.create')
        ->name('clients.vehicles');

    // Send invoice by email
    Route::post('/invoices/{invoiceId}/send', [MailController::class, 'sendInvoice'])
        ->middleware('permission:invoices.send')
        ->name('invoices.send');
});
