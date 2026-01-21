<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Book routes
    Route::resource('books', BookController::class);
    Route::get('/books-available', [BookController::class, 'available'])->name('books.available');
    Route::get('/books-statistics', [BookController::class, 'statistics'])->name('books.statistics');

    // Member routes
    Route::resource('members', MemberController::class);
    Route::post('/members/{member}/ban', [MemberController::class, 'ban'])->name('members.ban');
    Route::post('/members/{member}/unban', [MemberController::class, 'unban'])->name('members.unban');
    Route::post('/members/{member}/deactivate', [MemberController::class, 'deactivate'])->name('members.deactivate');
    Route::post('/members/{member}/activate', [MemberController::class, 'activate'])->name('members.activate');
    Route::get('/members-statistics', [MemberController::class, 'statistics'])->name('members.statistics');

    // Borrowing routes
    Route::resource('borrowings', BorrowingController::class);
    Route::post('/borrowings/{borrowing}/mark-returned', [BorrowingController::class, 'markReturned'])
        ->name('borrowings.mark-returned');
    Route::get('/borrowings-overdue', [BorrowingController::class, 'overdue'])
        ->name('borrowings.overdue');
});

require __DIR__ . '/auth.php';
