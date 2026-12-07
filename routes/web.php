<?php

use App\Http\Controllers\PartnerController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'frontend.pages.index')->name('home');

Route::get('/partner-register', [PartnerController::class, 'create'])->name('partner.register');
Route::post('/partner-register', [PartnerController::class, 'store'])->name('partner.register.store');
Route::post('/partner-check-unique', [PartnerController::class, 'checkUnique'])->name('partner.check.unique');
Route::get('/partner-application/pdf/{code}', [PartnerController::class, 'downloadApplicationPdf'])->name('partner.application.pdf');
Route::get('/partner-application/view-pdf/{code}', [PartnerController::class, 'viewApplicationPdf'])->name('partner.application.view_pdf');

Route::view('/about', 'frontend.pages.about')->name('about');
Route::view('/privacy-policy', 'frontend.pages.privacy_policy')->name('privacy.policy');
Route::get('/contact', [\App\Http\Controllers\ContactFormController::class, 'showContactForm'])->name('contact');
Route::post('/contact', [\App\Http\Controllers\ContactFormController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::view('/investor-trust', 'frontend.pages.investor_trust')->name('investor.trust');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// Meta Facebook Webhook Endpoints
Route::get('/facebook/webhook', [\App\Http\Controllers\FacebookWebhookController::class, 'verify'])->name('facebook.webhook.verify');
Route::post('/facebook/webhook', [\App\Http\Controllers\FacebookWebhookController::class, 'handle'])->name('facebook.webhook.handle');
Route::get('/api/facebook/webhook', [\App\Http\Controllers\FacebookWebhookController::class, 'verify']);
Route::post('/api/facebook/webhook', [\App\Http\Controllers\FacebookWebhookController::class, 'handle']);

// Twilio WhatsApp Webhook Endpoints
Route::match(['get', 'post'], '/twilio/whatsapp/webhook', [\App\Http\Controllers\TwilioWebhookController::class, 'incoming'])->name('twilio.whatsapp.webhook');
Route::match(['get', 'post'], '/api/twilio/whatsapp/webhook', [\App\Http\Controllers\TwilioWebhookController::class, 'incoming']);
Route::match(['get', 'post'], '/twilio/whatsapp/status', [\App\Http\Controllers\TwilioWebhookController::class, 'status'])->name('twilio.whatsapp.status');
Route::match(['get', 'post'], '/api/twilio/whatsapp/status', [\App\Http\Controllers\TwilioWebhookController::class, 'status']);

require __DIR__.'/settings.php';
require __DIR__.'/admin-routes.php';
