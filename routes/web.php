<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LogoutController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => redirect()->route(Auth::check() ? 'catat' : 'login'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', fn () => Inertia::render('auth/login', [
        'googleRedirectUrl' => route('auth.google.redirect'),
    ]))->name('login');

    Route::get('auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::post('logout', LogoutController::class)->middleware('auth')->name('logout');

Route::inertia('catat', 'shell')->middleware('auth')->name('catat');
