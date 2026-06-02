<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::view('/', 'welcome')->name('welcome');
Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy-policy');
Route::view('/terms-of-service', 'pages.terms-of-service')->name('terms-of-service');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Auth routes (Laravel UI)
Auth::routes(['verify' => true]);

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/ai', 'ai.chat')->name('ai.chat');
    Route::view('/settings', 'settings.index')->name('settings.index');

    Route::get('/media', [MediaController::class, 'index'])
        ->middleware('permission:media.view')
        ->name('media.index');

    // Admin
    Route::middleware('role:Administrator')->group(function () {
        Route::view('/users', 'admin.users')->name('admin.users');
    });

    // Subscription & Billing
    Route::view('/pricing', 'subscription.pricing')->name('subscription.pricing');
    Route::view('/subscription', 'subscription.manage')->name('subscription.manage');
    Route::post('/subscription/checkout', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::get('/subscription/success', [SubscriptionController::class, 'success'])->name('subscription.success');
    Route::get('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::post('/subscription/resume', [SubscriptionController::class, 'resume'])->name('subscription.resume');
    Route::get('/billing-portal', [SubscriptionController::class, 'billingPortal'])->name('billing.portal');

    // Impersonation
    Route::impersonate();
});

// Stripe Webhook
Route::post('/stripe/webhook', [WebhookController::class, 'handleWebhook'])->name('stripe.webhook');
