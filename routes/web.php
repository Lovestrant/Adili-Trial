<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('home')
        ->route('verification.success')
        ->with('verified', true);
})->middleware(['signed'])->name('verification.verify');

Route::get('/email-verified', function () {
    return view('auth.verify-email');
})->name('verification.success');

Route::get('/home', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');