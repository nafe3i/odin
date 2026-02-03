<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/registre', [AuthController::class, 'showregistre'])->name('registre');
Route::post('/registre', [AuthController::class, 'registre']);

Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/index', [AuthController::class, 'index'])->middleware('auth', 'active');

Route::get('/inactive', function () {
    return 'Votre compte est désactivé.';
});
