<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeanController;
use App\Http\Controllers\DistributorController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [BeanController::class, 'getBeanOfTheDay'])->name('home');

    Route::get('/upload', [BeanController::class, 'showUpload'])->name('upload');
    Route::post('/upload', [BeanController::class, 'storeUpload'])->name('upload.store');

    Route::get('/catalog', [BeanController::class, 'getBeanList'])->name('catalog');

    Route::get('/order-status', [BeanController::class, 'getOrderStatus'])->name('order.status');

    Route::get('/distributors', [DistributorController::class, 'index'])->name('distributors');
    Route::get('/distributors/add', [DistributorController::class, 'create'])->name('distributors.create');
    Route::post('/distributors', [DistributorController::class, 'store'])->name('distributors.store');
    Route::get('/distributors/{id}/edit', [DistributorController::class, 'edit'])->name('distributors.edit');
    Route::put('/distributors/{id}', [DistributorController::class, 'update'])->name('distributors.update');
});
