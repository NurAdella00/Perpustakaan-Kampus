<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\BookRequestController as AdminBookRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', HomeController::class)->name('home');

Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{book}', [CatalogController::class, 'show'])->name('catalog.show');

Route::get('/usulan-buku', [BookRequestController::class, 'create'])->name('book-requests.create');
Route::post('/usulan-buku', [BookRequestController::class, 'store'])->name('book-requests.store');

Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    // Admin & Editor Shared Panel Routes
    Route::middleware(['auth', 'role:admin,editor'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('books', AdminBookController::class)->except(['show']);
        Route::resource('posts', AdminPostController::class)->except(['show']);
        Route::resource('facilities', AdminFacilityController::class)->except(['show']);
    });

    // Admin-Only Routes (Editor receives HTTP 403)
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/book-requests', [AdminBookRequestController::class, 'index'])->name('book-requests.index');
        Route::get('/book-requests/{bookRequest}', [AdminBookRequestController::class, 'show'])->name('book-requests.show');
        Route::patch('/book-requests/{bookRequest}/status', [AdminBookRequestController::class, 'updateStatus'])->name('book-requests.status');
        Route::delete('/book-requests/{bookRequest}', [AdminBookRequestController::class, 'destroy'])->name('book-requests.destroy');

        Route::resource('users', AdminUserController::class)->except(['show']);
    });
});
