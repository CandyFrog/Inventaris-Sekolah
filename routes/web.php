<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\StudentController::class, 'index'])->name('welcome');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('welcome');
    })->name('dashboard');

    // Student Routes (Protected Actions)
    Route::middleware(['verified'])->group(function () {
        Route::post('/borrowings', [App\Http\Controllers\BorrowingController::class, 'store'])->name('borrowings.store');
        Route::get('/history', [App\Http\Controllers\StudentController::class, 'history'])->name('student.history');
        Route::patch('/borrowings/{borrowing}/return', [App\Http\Controllers\StudentController::class, 'returnItem'])->name('borrowings.return');
    });

    // Admin Routes
    Route::middleware(['verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
        Route::resource('items', App\Http\Controllers\ItemController::class);

        // Borrowing Management
        Route::get('/borrowings', [App\Http\Controllers\BorrowingController::class, 'index'])->name('borrowings.index');
        Route::patch('/borrowings/{borrowing}', [App\Http\Controllers\BorrowingController::class, 'update'])->name('borrowings.update');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
