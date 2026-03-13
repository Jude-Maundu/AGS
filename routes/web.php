<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SecretaryDashboardController;
use App\Http\Controllers\Admin\MechanicDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\PartController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\JobCardController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MpesaCallbackController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Public API route for M-Pesa STK Push (uses API key)
Route::post('/api/stk-push', [AdminPaymentController::class, 'sendStkPushApi'])->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)->name('api.stk-push');
Route::get('/api/stk-status/{checkoutId}', [AdminPaymentController::class, 'checkStkStatusApi'])->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)->name('api.stk-status');

// Dashboard routing with auth check
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin Dashboard
    Route::middleware(['role:admin,manager'])->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('/admin/dashboard/reset-data', [AdminDashboardController::class, 'resetData'])->name('admin.dashboard.reset-data');
        
        // Admin CRUD Resources - User Management
        Route::resource('admin/users', UserController::class)->names('admin.users');
    });
    
    // Shared CRUD Resources - Accessible to Admin, Secretary, and Mechanic
    Route::middleware(['role:admin,manager,secretary,service_advisor,cashier,mechanic,technician'])->group(function () {
        // All roles can access these
        Route::resource('admin/customers', CustomerController::class)->names('admin.customers');
        Route::resource('admin/vehicles', VehicleController::class)->names('admin.vehicles');
        Route::resource('admin/appointments', AppointmentController::class)->names('admin.appointments');
        Route::resource('admin/jobcards', JobCardController::class)->names('admin.jobcards');
        Route::resource('admin/tasks', TaskController::class)->names('admin.tasks');
        Route::resource('admin/parts', PartController::class)->names('admin.parts');
        Route::resource('admin/invoices', InvoiceController::class)->names('admin.invoices');
        Route::resource('admin/quotes', QuoteController::class)->names('admin.quotes');
        Route::post('admin/quotes/{quote}/convert-to-invoice', [QuoteController::class, 'convertToInvoice'])->name('admin.quotes.convert-to-invoice');
        Route::post('admin/quotes/{quote}/send-email', [QuoteController::class, 'sendEmail'])->name('admin.quotes.send-email');
        Route::post('admin/quotes/{quote}/approve', [QuoteController::class, 'approve'])->name('admin.quotes.approve');
        Route::post('admin/quotes/{quote}/reject', [QuoteController::class, 'reject'])->name('admin.quotes.reject');
        Route::get('admin/quotes/{quote}/download-pdf', [QuoteController::class, 'downloadPdf'])->name('admin.quotes.download-pdf');
        Route::resource('admin/payments', AdminPaymentController::class)->names('admin.payments');
        Route::get('admin/payments/{payment}/download-receipt', [AdminPaymentController::class, 'downloadReceipt'])->name('admin.payments.download-receipt');
        
        // Invoice details for auto-fill
        Route::get('admin/payments/{invoice}/get-details', [AdminPaymentController::class, 'getInvoiceDetails'])->name('admin.payments.get-details');
        
        // M-Pesa STK Push for admin payment creation
        Route::post('admin/payments/send-stk-push', [AdminPaymentController::class, 'sendStkPush'])->name('admin.payments.send-stk-push');
        Route::get('admin/payments/check-stk-status/{checkoutId}', [AdminPaymentController::class, 'checkStkStatus'])->name('admin.payments.check-stk-status');
    });
    
    // Secretary Dashboard
    Route::middleware(['role:secretary,service_advisor,cashier'])->group(function () {
        Route::get('/secretary/dashboard', [SecretaryDashboardController::class, 'index'])->name('secretary.dashboard');
    });
    
    // Mechanic Dashboard
    Route::middleware(['role:mechanic,technician'])->group(function () {
        Route::get('/mechanic/dashboard', [MechanicDashboardController::class, 'index'])->name('mechanic.dashboard');
    });

    // Customer Portal
    Route::middleware(['role:customer'])->group(function () {
        Route::get('/customer/portal', [CustomerPortalController::class, 'index'])->name('customer.portal');
    });

    // CSRF Token endpoint for AJAX requests
    Route::get('/csrf-token', function () {
        return response()->json(['csrf_token' => csrf_token()]);
    })->name('csrf-token');

    // Payment Management
    Route::prefix('payments')->name('payment.')->group(function () {
        Route::get('/invoice/{invoice}', [PaymentController::class, 'show'])->name('show');
        Route::post('/invoice/{invoice}/mpesa', [PaymentController::class, 'initiateMpesa'])->name('initiate-mpesa');
        Route::post('/invoice/{invoice}/manual', [PaymentController::class, 'recordManualPayment'])->name('record-manual');
        Route::get('/{payment}/check-status', [PaymentController::class, 'checkStatus'])->name('check-status');
        Route::get('/{invoice}/history', [PaymentController::class, 'paymentHistory'])->name('history');
        Route::get('/{payment}/receipt', [PaymentController::class, 'receipt'])->name('receipt');
        Route::post('/{payment}/refund', [PaymentController::class, 'initiateRefund'])->name('refund');
        
        // Payment Reminders
        Route::post('/invoice/{invoice}/send-reminder', [PaymentController::class, 'sendReminder'])->name('send-reminder');
        Route::get('/{invoice}/reminders', [PaymentController::class, 'reminders'])->name('reminders');
        Route::post('/bulk-reminders', [PaymentController::class, 'sendBulkReminders'])->name('bulk-reminders');
    });
});

// M-Pesa Callback (Outside Auth - Requires Verification)
Route::post('/api/mpesa/callback', [MpesaCallbackController::class, 'handlePaymentCallback'])->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)->name('mpesa.callback');
Route::post('/api/mpesa/validation', [MpesaCallbackController::class, 'validateTransaction'])->name('mpesa.validation');
Route::post('/api/mpesa/confirmation', [MpesaCallbackController::class, 'confirmTransaction'])->name('mpesa.confirmation');