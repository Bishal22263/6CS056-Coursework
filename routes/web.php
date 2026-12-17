<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RegisterController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

// Only for logged-out users
Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1,register');

    Route::post('/check-email', function (Request $request) {
        $request->validate(['email' => ['required', 'email']]);

        return response()->json([
            'exists' => User::where('email', $request->email)->exists(),
        ]);
    })->middleware('throttle:30,1,check-email');

    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1,login');

    Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'send'])->middleware('throttle:5,1,forgot');
    Route::view('/reset-password/{token}', 'auth.reset-password')->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update']);
});

// Email verification link (works without logging in)
Route::get('/verify-email/{id}/{hash}', function (string $id, string $hash) {
    $user = User::findOrFail($id);
    abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    return redirect()->route('login')->with('status', 'Email verified. Please log in.');
})->middleware(['signed', 'throttle:6,1,verify'])->name('verification.verify');

// Only for logged-in users
Route::middleware('auth')->group(function () {
    Route::view('/verify-email', 'auth.verify-email')->name('verification.notice');

    Route::post('/email/resend', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Link sent.');
    })->middleware('throttle:3,1,resend');

    Route::post('/logout', [LoginController::class, 'destroy']);
    Route::view('/dashboard', 'dashboard')->middleware('verified')->name('dashboard');
});

Route::get('/owner', fn () => 'Owner area')->middleware(['auth', 'verified', 'role:owner']);