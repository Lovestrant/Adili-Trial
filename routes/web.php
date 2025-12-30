<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['verify' => true]);

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/home')->with('verified', true);
})->middleware(['auth','signed'])->name('verification.verify');

Route::get('/email-verified', function () {
    return view('auth.verify-email');
})->name('verification.success');

Route::get('/home', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
