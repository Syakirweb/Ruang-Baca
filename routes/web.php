<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// ----------------------------
// Root: Halaman utama = User Books
// ----------------------------
Route::get('/', function () {
    return redirect()->route('user.books');
});

// ----------------------------
// Public (User bisa lihat buku)
// ----------------------------
Route::get('/books', [BookController::class, 'userIndex'])->name('user.books');

// ----------------------------
// Admin (CRUD buku - login dulu)
// ----------------------------
Route::middleware(['auth'])->group(function () {
    Route::resource('admin/books', BookController::class);

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ----------------------------
// Auth Routes (Login / Logout)
// ----------------------------
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

require __DIR__.'/auth.php';
