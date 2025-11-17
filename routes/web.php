<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\IndexController;

Route::get('/',action: [IndexController::class,'index']);
Route::get('/about',action: [IndexController::class,'about']);
Route::get('/contact',action: [IndexController::class,'contact']);
Route::get('/job',[JobController::class,'index']);
