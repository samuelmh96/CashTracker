<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('auth/login',[LoginController::class, 'index'])->name('login');
Route::post('auth/login',[LoginController::class, 'store'])->name('login.store');

Route::get('auth/register',[RegisterController::class, 'index'])->name('register');
Route::post('auth/register',[RegisterController::class, 'store'])->name('register.store');

Route::get('/email/veryfy/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('dashboard')->with('success', '¡Tu correo electrónico ha sido verificado con éxito! Ahora puedes acceder a tu cuenta.');
})->middleware('auth', 'signed')->name('verification.verify');

Route::get('/email/verify', function () {
     return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Se ha enviado un nuevo enlace de verificación a tu correo electrónico.');
})->middleware(['auth', 'throttle:1,1'])->name('verification.send');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login')->with('success', 'Has cerrado sesión correctamente.');
})->name('logout');
