<?php

use App\Http\Controllers\usercontroller;
use Illuminate\Support\Facades\Route;

Route::get('/signup',[userController::class,'signup']);

Route::post('/signupuser',[userController::class,'signupUser'])->name("user.signup");

Route::get('/login',[userController::class,'login']);
Route::post('/loginuser',[userController::class,'loginUser']);

Route::get('/dashboard',[userController::class,'dashboard']);

Route::get('/logout',[userController::class,'logout']);


