<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::resource('/admin/roles', RoleController::class, ['except' => ['show']]);

    Route::get('/admin/categories/recycle', [CategoryController::class, 'recycle'])->name('category.recycle');
    Route::put('/admin/categories/recycle/{id}', [CategoryController::class, 'restore'])->name('category.restore');
    Route::resource('/admin/categories', CategoryController::class);


    Route::get('/admin/items/recycle', [ItemController::class, 'recycle'])->name('item.recycle');
    Route::put('/admin/items/recycle/{id}', [ItemController::class, 'restore'])->name('item.restore');
    Route::put('/admin/items/status/{id}', [ItemController::class, 'updateStatus'])->name('item.updateStatus');
    Route::resource('/admin/items', ItemController::class);


    Route::get('/admin/transactions/recycle', [TransactionController::class, 'recycle'])->name('transaction.recycle');
    Route::put('/admin/transactions/recycle/{id}', [TransactionController::class, 'restore'])->name('transaction.restore');
    Route::resource('/admin/transactions', TransactionController::class);
});
