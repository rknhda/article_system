<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('pages.auth.login');
});
Route::middleware(['auth'])->group(function () {


    Route::get('/home', [ArticleController::class, 'index'])->name('dashboard');
    Route::resource('articles', ArticleController::class);
    Route::get('/profile', [DashboardController::class, 'authUser'])->name('profile');

  
});
