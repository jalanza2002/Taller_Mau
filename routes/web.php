<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Business\CarRecordController;
use App\Http\Controllers\Business\ClientController;
use App\Http\Controllers\Business\VehicleController;
use App\Http\Controllers\Business\InvoiceController;
use App\Http\Controllers\Business\UserController;
use App\Http\Controllers\Business\MailController;
use App\Http\Controllers\Business\AuthController;
use Illuminate\Support\Facades\Auth;

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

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

// Dashboard
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Behind here we add the routes for the diferents task of the website.

    //Vehicle
    Route::resource('vehicles', VehicleController::class);

    //User*********************************************************************************
    Route::resource('users', UserController::class);

    //Client*********************************************************************************
    Route::resource('clients', ClientController::class);

    //CarRecords*********************************************************************************
    Route::resource('carrecords', CarRecordController::class);

    //Invoice*************************************************************************************
    Route::resource('invoices', InvoiceController::class)
        ->except(['edit', 'update', 'destroy']);

    Route::get('/clients/{clientId}/vehicles', [InvoiceController::class, 'getVehiclesByClient'])
        ->name('clients.vehicles');

    //Send Email********************************************************************************************
    Route::post('/invoices/{invoiceId}/send', [MailController::class, 'sendInvoice'])
        ->name('invoices.send');
});
