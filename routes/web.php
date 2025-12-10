<?php

use App\Http\Controllers\AbouteController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Routing\Route as RoutingRoute;

Route::get('/', [IndexController::class]);
Route::get('/about', [AbouteController::class, ]);
Route::get('/contact', [ContactController::class]);



Route::get('/job', [JobController::class, 'index']);


Route::resource('blog',PostController::class);
Route::resource('comments',CommentController::class);
Route::resource('tags',TagController::class);


