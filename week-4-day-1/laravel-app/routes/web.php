<?php
use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\ProfileController;
Route::get('/', fn () => view('welcome'));
Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/profile', 'profile')->name('profile');
    Route::view('/account', 'account')->name('account');
});
require __DIR__.'/auth.php'; // Added by Laravel Breeze installation.
