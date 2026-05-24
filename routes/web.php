<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OnboardingController;

// ─── Public ───────────────────────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
    return view('welcome');
})->name('home');

// ─── Guest-only (redirect to dashboard if already logged in) ──────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ─── Protected (must be logged in) ────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    // Both auth & onboarded constraints
    Route::middleware(['onboarded'])->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

        Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding');
        Route::post('/onboarding/submit', [OnboardingController::class, 'submit'])->name('onboarding.submit');
        Route::post('/onboarding/generate-questions', [OnboardingController::class, 'generateQuestions'])->name('onboarding.generate-questions');

        // AI-Driven Remedial Path routes
        Route::get('/remedial-path', [\App\Http\Controllers\RemedialPathController::class, 'show'])->name('remedial-path');
        Route::post('/remedial-path/generate', [\App\Http\Controllers\RemedialPathController::class, 'generate'])->name('remedial-path.generate');
        Route::post('/remedial-path/toggle-step', [\App\Http\Controllers\RemedialPathController::class, 'toggleStep'])->name('remedial-path.toggle-step');

        // Cozy AI Focus Lounge
        Route::get('/focus-lounge', [\App\Http\Controllers\FocusLoungeController::class, 'index'])->name('focus-lounge');
        Route::post('/focus-lounge/message', [\App\Http\Controllers\FocusLoungeController::class, 'sendMessage'])->name('focus-lounge.message');
        
        // Student Network / Connect with Friends
        Route::get('/network', [\App\Http\Controllers\NetworkController::class, 'index'])->name('network');
        Route::post('/network/invite/{user}', [\App\Http\Controllers\NetworkController::class, 'sendInvite'])->name('network.invite');
        Route::post('/network/accept/{request}', [\App\Http\Controllers\NetworkController::class, 'acceptInvite'])->name('network.accept');
        Route::post('/network/reject/{request}', [\App\Http\Controllers\NetworkController::class, 'rejectInvite'])->name('network.reject');
        Route::post('/network/message', [\App\Http\Controllers\NetworkController::class, 'sendMessage'])->name('network.message');

        // XP Shop Routes
        Route::post('/shop/purchase', [\App\Http\Controllers\ShopController::class, 'purchaseTheme'])->name('shop.purchase');
        Route::post('/shop/activate', [\App\Http\Controllers\ShopController::class, 'activateTheme'])->name('shop.activate');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
