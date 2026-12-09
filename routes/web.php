<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Business\CarRecordsController;
use App\Http\Controllers\Business\ClientController;
use App\Http\Controllers\Business\VehicleController;
use App\Http\Controllers\Business\InvoiceController;
use App\Http\Controllers\Business\UserController;
use App\Http\Controllers\Business\MailController;

Route::get('/', function () {
    return view('welcome');
});

//Vehicle
Route::resource('vehicles', VehicleController::class);

//User*********************************************************************************
Route::resource('users', UserController::class);

//Client*********************************************************************************
Route::resource('clients', ClientController::class);

//CarRecords*********************************************************************************
Route::resource('carrecords', CarRecordsController::class);

//Invoice*************************************************************************************
Route::resource('invoices', InvoiceController::class)
    ->except(['edit', 'update', 'destroy']);

Route::get('/clients/{clientId}/vehicles', [InvoiceController::class, 'getVehiclesByClient'])
    ->name('clients.vehicles');

//Send Email********************************************************************************************
Route::post('/invoices/{invoiceId}/send', [MailController::class, 'sendInvoice'])
    ->name('invoices.send');
