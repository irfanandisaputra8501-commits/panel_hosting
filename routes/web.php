<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\PackageController as AdminPackage;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Admin\HostingController as AdminHosting;
use App\Http\Controllers\Admin\PaymentMethodController as AdminPaymentMethod;
use App\Http\Controllers\Admin\SettingController as AdminSetting;

// User Controllers
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\OrderController as UserOrder;
use App\Http\Controllers\User\HostingController as UserHosting;
use App\Http\Controllers\User\InvoiceController as UserInvoice;
use App\Http\Controllers\User\PaymentController as UserPayment;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('auth/google', [App\Http\Controllers\Auth\GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [App\Http\Controllers\Auth\GoogleController::class, 'handleGoogleCallback']);

Route::get('/', function () {
    return view('welcome');
});

Route::post('/newsletter', [App\Http\Controllers\NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Orders
    Route::get('/order', [UserOrder::class, 'index'])->name('order.index');
    Route::post('/order', [UserOrder::class, 'store'])->name('order.store');

    // Invoices
    Route::get('/invoices', [UserInvoice::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [UserInvoice::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/download', [UserInvoice::class, 'download'])->name('invoices.download');

    // Payments
    Route::post('/payments/{invoice}', [UserPayment::class, 'store'])->name('payments.store');

    // Hostings
    Route::get('/hostings', [UserHosting::class, 'index'])->name('hostings.index');
    Route::get('/hostings/{hosting}', [UserHosting::class, 'show'])->name('hostings.show');
});

Route::middleware(['auth'])->group(function () {
    // Support Chat
    Route::post('/chat/send', [App\Http\Controllers\SupportChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/messages', [App\Http\Controllers\SupportChatController::class, 'fetchMessages'])->name('chat.messages');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Support Chat Admin
    Route::get('/support', [App\Http\Controllers\SupportChatController::class, 'adminIndex'])->name('support.index');
    Route::get('/support/{conversation}', [App\Http\Controllers\SupportChatController::class, 'adminChat'])->name('support.chat');
    Route::post('/support/send', [App\Http\Controllers\SupportChatController::class, 'sendMessage'])->name('support.send');
    
    Route::resource('packages', AdminPackage::class);
    Route::post('/packages/bulk-destroy', [AdminPackage::class, 'bulkDestroy'])->name('packages.bulk-destroy');
    
    Route::resource('users', AdminUser::class);
    Route::post('/users/bulk-destroy', [AdminUser::class, 'bulkDestroy'])->name('users.bulk-destroy');
    
    Route::resource('payment-methods', AdminPaymentMethod::class);
    Route::post('/payment-methods/bulk-destroy', [AdminPaymentMethod::class, 'bulkDestroy'])->name('payment-methods.bulk-destroy');
    
    Route::resource('settings', AdminSetting::class);

    Route::get('/hostings', [AdminHosting::class, 'index'])->name('hostings.index');
    Route::get('/hostings/{hosting}', [AdminHosting::class, 'show'])->name('hostings.show');
    Route::post('/hostings/{hosting}/activate', [AdminHosting::class, 'activate'])->name('hostings.activate');
    Route::post('/hostings/{hosting}/suspend', [AdminHosting::class, 'suspend'])->name('hostings.suspend');
    Route::post('/hostings/bulk-suspend', [AdminHosting::class, 'bulkSuspend'])->name('hostings.bulk-suspend');
    
    // Admin Payment Verification
    Route::get('/payments', [UserPayment::class, 'adminIndex'])->name('payments.index');
    Route::post('/payments/{payment}/verify', [UserPayment::class, 'verify'])->name('payments.verify');
    Route::post('/payments/bulk-verify', [UserPayment::class, 'bulkVerify'])->name('payments.bulk-verify');
});

require __DIR__.'/auth.php';
