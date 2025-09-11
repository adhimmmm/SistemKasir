<?php

use Livewire\Livewire;
use App\Http\Livewire\Cashier;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group( function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        //route untuk halaman admin selain dashboard
        Route::prefix('admin')->group(function () {            
            Route::resource('manajemenProduct', ProductController::class)->names('manajementProduct');
            Route::resource('manajementCategory', CategoryController::class)->names('manajementCategory');
        });

        //route untuk halaman cashier 
        Route::get('/cashier', [CashierController::class, 'index'])->name('cashier');

        //route untuk halaman Order
        Route::get('/order', [OrderController::class, 'index'])->name('order.index');
        Route::get('/order/{id}/detail', [OrderController::class, 'show'])->name('order.show');

    });
    

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
