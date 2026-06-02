<?php

use Illuminate\Support\Facades\Route;

// Public pages
Route::view('/', 'welcome')->name('welcome');
Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy-policy');
Route::view('/terms-of-service', 'pages.terms-of-service')->name('terms-of-service');
Route::view('/contact', 'pages.contact')->name('contact');

// Auth routes (Laravel UI)
Auth::routes(['verify' => true]);

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/media', [\App\Http\Controllers\MediaController::class, 'index'])
        ->middleware('permission:media.view')
        ->name('media.index');

    // Admin
    Route::middleware('role:Administrator')->group(function () {
        Route::view('/users', 'admin.users')->name('admin.users');
    });

    // Subscription & Billing
    Route::view('/pricing', 'subscription.pricing')->name('subscription.pricing');
    Route::view('/subscription', 'subscription.manage')->name('subscription.manage');
    Route::post('/subscription/checkout', [\App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::get('/subscription/success', [\App\Http\Controllers\SubscriptionController::class, 'success'])->name('subscription.success');
    Route::get('/subscription/cancel', [\App\Http\Controllers\SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::post('/subscription/resume', [\App\Http\Controllers\SubscriptionController::class, 'resume'])->name('subscription.resume');
    Route::get('/billing-portal', [\App\Http\Controllers\SubscriptionController::class, 'billingPortal'])->name('billing.portal');

    // Impersonation
    Route::impersonate();
});

// Stripe Webhook
Route::post('/stripe/webhook', [\App\Http\Controllers\WebhookController::class, 'handleWebhook'])->name('stripe.webhook');
