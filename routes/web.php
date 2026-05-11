<?php

use App\Http\Controllers\AdminActivityController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ProfileActivityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ReadingStatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('books.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Books - all authenticated users can view
Route::middleware('auth')->group(function () {
    Route::get('/books', [BookController::class, 'index'])->name('books.index');

    // Admin only CRUD
    Route::middleware('admin')->group(function () {
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    });

    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Favorites
    Route::post('/books/{book}/favorite', [FavoritesController::class, 'toggle'])
        ->name('books.favorite.toggle');

    // Reading Status
    Route::post('/books/{book}/reading-status', [ReadingStatusController::class, 'update'])
        ->name('books.reading-status.update');

    // Ratings
    Route::post('/books/{book}/rating', [RatingController::class, 'store'])
        ->name('books.rating.store');

    // Genres
    Route::get('/genres/{genre}', [GenreController::class, 'show'])
        ->name('genres.show');

    // Profile Activity
    Route::get('/profile/activity', [ProfileActivityController::class, 'show'])
        ->name('profile.activity');

    // Admin Activity
    Route::middleware('admin')->group(function () {
        Route::get('/admin/activity', [AdminActivityController::class, 'index'])
            ->name('admin.activity.index');
        Route::get('/admin/activity/{user}', [AdminActivityController::class, 'show'])
            ->name('admin.activity.show');
        Route::get('/admin/users', [AdminUserController::class, 'index'])
            ->name('admin.users.index');
    });
});

require __DIR__.'/auth.php';
