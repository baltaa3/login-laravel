<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Session;

Route::get('/', [AuthController::class, 'showLogin']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', function(){ return view('auth.register'); });
Route::post('/register', [AuthController::class, 'register']);

Route::get('/change-password', function(){ return view('auth.change-password'); });
Route::post('/change-password', [AuthController::class, 'changePassword']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function() {
    if (!Session::has('usuario_id')) return redirect('/login');
    return view('dashboard.welcome');
});