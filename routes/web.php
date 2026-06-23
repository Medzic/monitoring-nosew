<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('general-dashboard');
});

Route::get('/history', function () {
    return view('guest-history');
})->name('history');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/data-admin', function () {
        return view('data-admin');
    })->name('data-admin');
});
