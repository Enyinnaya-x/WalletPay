<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\TransactionsController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/register', function () {
    return view('livewire.auth.register');
})->name('register');

Route::get('/login', function () {
    return view('livewire.auth.login');
})->name('login');

Route::get('/getAccountName/{acctNum}', [TransactionsController::class, 'getAccountName'])
    ->name('getAccountName');

Route::post('/transfer', [TransactionsController::class, 'store']);

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
