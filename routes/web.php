<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\LoginController;

// Страница входа
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Страница создания заявки (доступна всем)
Route::get('/', [RequestController::class, 'create'])->name('requests.create');
Route::post('/', [RequestController::class, 'store'])->name('requests.store');

// Панель диспетчера (с проверкой роли)
Route::get('/dispatcher', [RequestController::class, 'dispatcherPanel'])->name('dispatcher.panel')
    ->middleware('checkrole:dispatcher');
Route::post('/requests/{id}/assign', [RequestController::class, 'assign'])->name('requests.assign')
    ->middleware('checkrole:dispatcher');
Route::post('/requests/{id}/cancel', [RequestController::class, 'cancel'])->name('requests.cancel')
    ->middleware('checkrole:dispatcher');

// Панель мастера (с проверкой роли)
Route::get('/master', [RequestController::class, 'masterPanel'])->name('master.panel')
    ->middleware('checkrole:master');
Route::post('/requests/{id}/take', [RequestController::class, 'take'])->name('requests.take')
    ->middleware('checkrole:master');
Route::post('/requests/{id}/complete', [RequestController::class, 'complete'])->name('requests.complete')
    ->middleware('checkrole:master');