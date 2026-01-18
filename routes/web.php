<?php

use App\Http\Controllers\ActionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ActionController::class, 'home'])->name('home');
Route::get('/settings', [ActionController::class, 'showSettings'])->name('settings');
Route::post('/settings', [ActionController::class, 'saveSettings']);
Route::post('/do', [ActionController::class, 'doAction'])->name('do');
Route::get('/stats', [ActionController::class, 'stats'])->name('stats');
