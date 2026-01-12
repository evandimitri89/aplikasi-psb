<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrantController;

// Form
Route::get('/', function () {
    return view('auth.register');
});

// Proses
Route::post('/register', [RegistrantController::class, 'store'])
    ->name('register');
