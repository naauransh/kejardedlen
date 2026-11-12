<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Auth::routes();

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::view('/profil', 'user.profil')->name('user.profil');

    Route::prefix('mytasks')->name('user.mytasks.')->group(function () {
        Route::view('/', 'user.mytasks.index')->name('index');
        Route::view('/create', 'user.mytasks.create')->name('create');
        Route::view('/edit', 'user.mytasks.edit')->name('edit');
    });

});