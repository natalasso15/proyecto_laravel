<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
Route::post('/login', [InicioController::class, 'login'])
    ->name('login');
Route::get('/', [InicioController::class, 'showIndex']);
Route::get('/register', [InicioController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [InicioController::class, 'register']);