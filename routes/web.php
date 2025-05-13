<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TrashController;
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

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('/admin/users', UserController::class);

    Route::resource('/admin/roles', RoleController::class);

    Route::resource('/admin/categories', CategoryController::class);


    Route::put('/admin/items/status/{id}', [ItemController::class, 'updateStatus'])->name('item.updateStatus');
    Route::resource('/admin/items', ItemController::class);


    Route::resource('/admin/transactions', TransactionController::class);

    Route::get('/admin/trash', [TrashController::class, 'index'])->name('trash.index');

    Route::get('/admin/trash/user', [UserController::class, 'recycle'])->name('user.recycle');
    Route::put('/admin/trash/user/{id}', [UserController::class, 'restore'])->name('user.restore');

    Route::get('/admin/trash/role', [RoleController::class, 'recycle'])->name('role.recycle');
    Route::put('/admin/trash/role/{id}', [RoleController::class, 'restore'])->name('role.restore');

    Route::get('/admin/trash/category', [CategoryController::class, 'recycle'])->name('category.recycle');
    Route::put('/admin/trash/category/{id}', [CategoryController::class, 'restore'])->name('category.restore');

    Route::get('/admin/trash/transaction', [TransactionController::class, 'recycle'])->name('transaction.recycle');
    Route::put('/admin/trash/transaction/{id}', [TransactionController::class, 'restore'])->name('transaction.restore');

    Route::get('/admin/trash/item', [ItemController::class, 'recycle'])->name('item.recycle');
    Route::put('/admin/trash/item/{id}', [ItemController::class, 'restore'])->name('item.restore');
});
