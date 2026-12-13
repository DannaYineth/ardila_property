<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ComparableController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesignProposalController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyAiExtractionController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyImageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

if (app()->environment(['local', 'testing'])) {
    Route::get('/design-proposals/{concept}/{screen}', [DesignProposalController::class, 'show'])
        ->whereIn('concept', ['concept-a', 'concept-b', 'concept-c'])
        ->whereIn('screen', ['login', 'dashboard', 'properties', 'gemini'])
        ->name('design.proposals.show');
}

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/forgot-password', [AuthenticatedSessionController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthenticatedSessionController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthenticatedSessionController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthenticatedSessionController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard (Module 2)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Module 1)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Properties On Market (Module 3 & 6)
    // Debe ir ANTES del resource, si no "properties/check-address" se confunde con properties/{property}.
    Route::get('/properties/check-address', [PropertyController::class, 'checkAddress'])
        ->middleware('throttle:60,1')
        ->name('properties.check-address');
    Route::resource('properties', PropertyController::class);
    Route::post('/properties/{property}/images', [PropertyImageController::class, 'store'])->name('properties.images.store');
    Route::get('/properties/{property}/images/{image}', [PropertyImageController::class, 'show'])->name('properties.images.show');
    Route::patch('/properties/{property}/images/{image}', [PropertyImageController::class, 'update'])->name('properties.images.update');
    Route::delete('/properties/{property}/images/{image}', [PropertyImageController::class, 'destroy'])->name('properties.images.destroy');
    Route::patch('/properties/{property}/status', [PropertyController::class, 'updateStatus'])
        ->name('properties.status.update');

    // Comparables (Module 4)
    Route::post('/properties/{property}/comparables', [ComparableController::class, 'store'])
        ->name('properties.comparables.store');
    Route::get('/properties/{property}/comparables/{comparable}/edit', [ComparableController::class, 'edit'])
        ->name('properties.comparables.edit');
    Route::put('/properties/{property}/comparables/{comparable}', [ComparableController::class, 'update'])
        ->name('properties.comparables.update');
    Route::delete('/properties/{property}/comparables/{comparable}', [ComparableController::class, 'destroy'])
        ->name('properties.comparables.destroy');

    // AI Extraction (Module 5) - Rate limited
    Route::post('/ai/extract', [PropertyAiExtractionController::class, 'extract'])
        ->middleware('throttle:20,1')
        ->name('ai.extract');
    Route::post('/ai/{extraction}/confirm', [PropertyAiExtractionController::class, 'confirm'])
        ->name('ai.confirm');

    // Reports & CSV Export (Module 7)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/properties', [ReportController::class, 'exportProperties'])
        ->name('reports.export.properties');
    Route::get('/reports/export/ai-extractions', [ReportController::class, 'exportAiExtractions'])
        ->name('reports.export.ai');

    // Academic Evaluation (Module 9)
    Route::get('/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::post('/evaluations', [EvaluationController::class, 'storeSession'])->name('evaluations.store');
    Route::get('/evaluations/{session}', [EvaluationController::class, 'show'])->name('evaluations.show');
    Route::post('/evaluations/{session}/results', [EvaluationController::class, 'storeResult'])->name('evaluations.results.store');
    Route::patch('/evaluations/{session}/complete', [EvaluationController::class, 'complete'])->name('evaluations.complete');

    // Admin-only: Users (Module 1) & Audit Logs (Module 8)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
});
