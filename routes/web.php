<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleAuthController;

Route::get('/', function () {
    return redirect('/admin');
});

// Google OAuth routes
Route::prefix('auth/google')->group(function () {
    Route::get('/', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

// Email Verification Routes
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (Illuminate\Http\Request $request) {
    $user = \App\Models\User::findOrFail($request->id);
    
    if (!hash_equals((string) $request->hash, sha1($user->getEmailForVerification()))) {
        abort(403);
    }
    
    if ($user->hasVerifiedEmail()) {
        return redirect('/admin')->with('message', 'Email ya verificado.');
    }
    
    $user->markEmailAsVerified();
    
    return redirect('/admin')->with('message', 'Email verificado exitosamente.');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function () {
    request()->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
