<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LostFoundController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('lost-found.index')
        : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/lost-found', [LostFoundController::class, 'index'])->name('lost-found.index');
    Route::get('/lost-found/create', [LostFoundController::class, 'create'])->name('lost-found.create');
    Route::post('/lost-found', [LostFoundController::class, 'store'])->name('lost-found.store');
    Route::get('/lost-found/{lostFoundItem}/edit', [LostFoundController::class, 'edit'])->name('lost-found.edit');
    Route::put('/lost-found/{lostFoundItem}', [LostFoundController::class, 'update'])->name('lost-found.update');
    Route::delete('/lost-found/{lostFoundItem}', [LostFoundController::class, 'destroy'])->name('lost-found.destroy');

    Route::post('/lost-found/{lostFoundItem}/claim', [LostFoundController::class, 'submitClaim'])->name('lost-found.claim');
    Route::patch('/claims/{itemClaim}/review', [LostFoundController::class, 'reviewClaim'])->name('claims.review');
    Route::patch('/lost-found/{lostFoundItem}/status', [LostFoundController::class, 'updateStatus'])->name('lost-found.status');
    Route::post('/notifications/read-all', [LostFoundController::class, 'markNotificationsRead'])->name('notifications.read');
});