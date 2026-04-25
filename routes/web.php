<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/about', [UserController::class, 'about'])
    ->middleware(['auth', 'verified'])
    ->name('about');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// PRODUCT ROUTES
// Hanya user yang ter-authorize (punya gate 'manage-product') yang bisa access
Route::middleware(['auth', 'can:manage-product'])->group(function () {
    Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
    Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::get('/product/edit/{product}', [ProductController::class, 'edit'])->name('product.edit');
    Route::delete('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
});

// CATEGORY ROUTES
// Route index (list): semua user yang sudah login bisa akses
// Route create, store, edit, update, destroy: hanya admin yang punya gate 'manage-category'
Route::middleware('auth')->group(function () {
    // Public routes - semua user bisa lihat list kategori
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    
    // Protected routes - hanya admin dengan gate 'manage-category'
    Route::middleware('can:manage-category')->group(function () {
        Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
        Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
        Route::get('/category/{kategori}/edit', [CategoryController::class, 'edit'])->name('category.edit');
        Route::put('/category/{kategori}', [CategoryController::class, 'update'])->name('category.update');
        Route::delete('/category/{kategori}', [CategoryController::class, 'destroy'])->name('category.destroy');
    });
});

require __DIR__.'/auth.php';
