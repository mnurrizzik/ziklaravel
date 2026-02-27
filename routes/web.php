<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// home
Route::get('/', [PageController::class, 'index'])->name('home');

// login
Route::get('/login', [PageController::class, 'login'])->name('login');

// data
Route::get('/data', [PageController::class, 'data'])->name('data');

Route::get('/portfolio/{slug}', [PageController::class, 'project_show'])
    ->name('project_show');