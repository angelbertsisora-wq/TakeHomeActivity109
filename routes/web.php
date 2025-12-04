<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('login');
})->name('login');

//----For Google redirect and callback functions
Route::get('/google/redirect', [App\Http\Controllers\GoogleLoginController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/google/callback', [App\Http\Controllers\GoogleLoginController::class, 'handleGoogleCallback'])->name('google.callback');

//----Calling dashboard after sign-in
Route::get('/', function () {
    $user = session('user'); // Retrieve user data from the session
    if ($user) {
        return view('dashboard', ['user' => $user]);
    }
    return view('welcome');
});
