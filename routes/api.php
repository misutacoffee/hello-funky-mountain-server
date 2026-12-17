<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\DevController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ManufacturerController;
use App\Http\Controllers\ManufacturerModelController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RentalController;
    
Route::get('guest/home', [GuestController::class, 'home']);
Route::get('guest/enter-demo-mode', [GuestController::class, 'enterDemoMode']);

// Route::middleware(['auth:sanctum', 'verified'])->group(function(){
    Route::get('home', [App\Http\Controllers\HomeController::class, 'show'])->middleware('auth:sanctum', 'verified');
    Route::resource('contracts', ContractController::class)->middleware('auth:sanctum', 'verified');
    Route::resource('equipment', EquipmentController::class)->middleware('auth:sanctum', 'verified');
    Route::resource('invoices', InvoiceController::class)->middleware('auth:sanctum', 'verified');
    Route::get('invoices/{uuid}/download', [InvoiceController::class, 'download'])->middleware('auth:sanctum', 'verified');
    Route::resource('manufacturers', ManufacturerController::class)->except(['index', 'show'])->middleware(['auth:sanctum', 'verified']);
    Route::resource('manufacturers', ManufacturerController::class)->only(['index', 'show']);
    Route::resource('messages', MessageController::class)->middleware('auth:sanctum', 'verified');
    Route::resource('models', ManufacturerModelController::class)->except(['index', 'show'])->middleware(['auth:sanctum', 'verified']);
    Route::resource('models', ManufacturerModelController::class)->only(['index', 'show']);
    Route::get('notifications/dismiss-all', [NotificationController::class, 'dismissAll'])->middleware(['auth:sanctum', 'verified']);
    Route::resource('notifications', NotificationController::class)->middleware('auth:sanctum', 'verified');
    Route::resource('rentals', RentalController::class)->middleware('auth:sanctum', 'verified');
    Route::get('manufacturers/{uuid}/models', [ManufacturerModelController::class, 'indexByManufacturer']);
    Route::get('manufacturers/{uuid}/models/create', [ManufacturerModelController::class, 'createByManufacturer'])->middleware('auth:sanctum', 'verified');
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum', 'verified');
    Route::get('contracts/{uuid}/rentals', [RentalController::class, 'indexByContract'])->middleware('auth:sanctum', 'verified');
    Route::get('contracts/{uuid}/invoices', [InvoiceController::class, 'indexByContract'])->middleware('auth:sanctum', 'verified');
    Route::get('contracts/{uuid}/invoices/create', [InvoiceController::class, 'createByContract'])->middleware('auth:sanctum', 'verified');
    Route::get('rentals/{uuid}/invoices', [InvoiceController::class, 'indexByRental'])->middleware('auth:sanctum', 'verified');
    Route::get('rentals/{uuid}/invoices/create', [InvoiceController::class, 'createByRental'])->middleware('auth:sanctum', 'verified');
// });

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:6,1');
Route::post('reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:6,1');
Route::post('register', [AuthController::class, 'register'])->middleware('throttle:6,1');

Route::get('email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    // TO DO 
    // validate signed link 
    $request->fulfill();
    return response()->json(['success' => true, 'message' => "Email successfully verified."]);
})->middleware(['auth:sanctum'])->name('verification.verify');

Route::post('email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return response()->json(['success' => true, 'message' => "Verification link sent."]);
})->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');
