<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentMethodController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('invoices.index');
});

// Invoice Routes
Route::resource('invoices', InvoiceController::class);
Route::post('invoices/{invoice}/mark-paid', [InvoiceController::class, 'markAsPaid'])->name('invoices.mark-paid');
Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'generatePdf'])->name('invoices.pdf');
Route::resource('payment-methods', PaymentMethodController::class); 
Route::get('invoices/{invoice}/whatsapp-message', [InvoiceController::class, 'getWhatsAppMessage'])->name('invoices.whatsapp-message');
Route::get('invoices/{invoice}/send-whatsapp', [InvoiceController::class, 'sendWhatsApp'])->name('invoices.send-whatsapp');
Route::get('invoices/{invoice}/send-whatsapp-pdf', [InvoiceController::class, 'sendWhatsAppWithPdf'])->name('invoices.send-whatsapp-pdf');

// Customer Routes
Route::resource('customers', CustomerController::class);