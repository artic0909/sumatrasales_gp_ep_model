<?php

use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\AdController;
use App\Http\Controllers\admin\ContactController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\EpController;
use App\Http\Controllers\admin\GpController;
use App\Http\Controllers\admin\InvestorController;
use App\Http\Controllers\admin\LeadController;
use App\Http\Controllers\admin\LeadFollowupController;
use App\Http\Controllers\admin\ProfileController;
use App\Http\Controllers\admin\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Authentication (Public)
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Protected Admin Routes (Guard: admin)
    Route::middleware(['auth:admin'])->group(function () {
        // Logout
        Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

        // Dashboard Overview
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Executive Partners (EP) Management
        Route::get('/ep', [EpController::class, 'index'])->name('ep.index');
        Route::get('/ep/{id}', [EpController::class, 'show'])->name('ep.show');
        Route::post('/ep/{id}/approve', [EpController::class, 'approve'])->name('ep.approve');
        Route::post('/ep/{id}/reject', [EpController::class, 'reject'])->name('ep.reject');
        Route::post('/ep/{id}/resend-email', [EpController::class, 'resendApprovalEmail'])->name('ep.resendEmail');
        Route::post('/ep/bulk-delete', [EpController::class, 'bulkDestroy'])->name('ep.bulkDestroy');
        Route::delete('/ep/{id}', [EpController::class, 'destroy'])->name('ep.destroy');

        // Ground Partners (GP) Management
        Route::get('/gp', [GpController::class, 'index'])->name('gp.index');
        Route::get('/gp/{id}', [GpController::class, 'show'])->name('gp.show');
        Route::post('/gp/{id}/approve', [GpController::class, 'approve'])->name('gp.approve');
        Route::post('/gp/{id}/reject', [GpController::class, 'reject'])->name('gp.reject');
        Route::post('/gp/{id}/resend-email', [GpController::class, 'resendApprovalEmail'])->name('gp.resendEmail');
        Route::post('/gp/bulk-delete', [GpController::class, 'bulkDestroy'])->name('gp.bulkDestroy');
        Route::delete('/gp/{id}', [GpController::class, 'destroy'])->name('gp.destroy');

        // Dynamic Website Content Settings (Phone, Email, Support, Investor Liaison)
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Investor Portal
        Route::get('/investor', [InvestorController::class, 'index'])->name('investor.index');

        // Contact Inquiries
        Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
        Route::post('/contact/purge-spam', [ContactController::class, 'purgeSpam'])->name('contact.purgeSpam');
        Route::get('/contact/{id}', [ContactController::class, 'show'])->name('contact.show');
        Route::post('/contact/{id}/toggle-status', [ContactController::class, 'toggleStatus'])->name('contact.toggleStatus');
        Route::post('/contact/bulk-delete', [ContactController::class, 'bulkDestroy'])->name('contact.bulkDestroy');
        Route::delete('/contact/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');

        // Facebook Ad Leads & Meta Conversions API (CAPI)
        Route::get('/ads', [AdController::class, 'index'])->name('ads.index');
        Route::post('/ads/refresh', [AdController::class, 'refresh'])->name('ads.refresh');

        // Lead Follow-ups (must be before /leads/{id})
        Route::get('/leads/followups', [LeadFollowupController::class, 'index'])->name('leads.followups.index');
        Route::post('/leads/{leadId}/followups', [LeadFollowupController::class, 'store'])->name('leads.followups.store');
        Route::get('/leads/{leadId}/followups-list', [LeadFollowupController::class, 'getFollowups'])->name('leads.followups.list');
        Route::delete('/leads/followups/{id}', [LeadFollowupController::class, 'destroy'])->name('leads.followups.destroy');

        Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
        Route::post('/leads/sync-past-leads', [LeadController::class, 'syncPastLeads'])->name('leads.syncPastLeads');
        Route::get('/leads/create', [LeadController::class, 'create'])->name('leads.create');
        Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
        Route::get('/leads/{id}', [LeadController::class, 'show'])->name('leads.show');
        Route::get('/leads/{id}/edit', [LeadController::class, 'edit'])->name('leads.edit');
        Route::put('/leads/{id}', [LeadController::class, 'update'])->name('leads.update');
        Route::post('/leads/{id}/status', [LeadController::class, 'updateStatus'])->name('leads.updateStatus');
        Route::post('/leads/{id}/sync-capi', [LeadController::class, 'syncCapi'])->name('leads.syncCapi');
        Route::post('/leads/{id}/send-whatsapp', [LeadController::class, 'sendWhatsApp'])->name('leads.sendWhatsApp');
        Route::post('/leads/bulk-delete', [LeadController::class, 'bulkDestroy'])->name('leads.bulkDestroy');
        Route::delete('/leads/{id}', [LeadController::class, 'destroy'])->name('leads.destroy');

        // Twilio WhatsApp Test
        Route::get('/whatsapp-test', [\App\Http\Controllers\TwilioWebhookController::class, 'testForm'])->name('whatsapp.test');
        Route::post('/whatsapp-test', [\App\Http\Controllers\TwilioWebhookController::class, 'sendTest'])->name('whatsapp.test.send');

        // Admin Profile & Settings
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    });
});
