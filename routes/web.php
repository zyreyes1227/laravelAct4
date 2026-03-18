<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
 
 
Route::get('/register', [UserController::class, 'showRegister']);
Route::post('/register', [UserController::class, 'register']);
 
 
Route::get('/login', [UserController::class, 'showLogin']);
Route::post('/login', [UserController::class, 'login']);
 
 
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth');
 
 
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');