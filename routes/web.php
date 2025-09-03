<?php

use App\Http\Controllers\ArticleGrabController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/users', [UserController::class, 'index']);
Route::get('/grab', [ArticleGrabController::class, 'form'])->name('grab.form');
Route::post('/grab', [ArticleGrabController::class, 'grab'])->name('grab.submit');