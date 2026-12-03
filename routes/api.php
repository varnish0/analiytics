<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/users', [UserController::class, 'getUsers']);
Route::post('/users/create', [UserController::class, 'createUser']);
Route::post('/users/login', [UserController::class, 'login']);
Route::put('/users/update_name', [UserController::class, 'updateName']);
