<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Panel\AuthController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\BookController;
use App\Http\Controllers\Panel\EditorialBoardController;
use App\Http\Controllers\Panel\PlagiarismController;

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('panel.logout');

Route::middleware(['panel', 'nocache'])->prefix('panel')->name('panel.')->group(function () {

  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  Route::get('/books', [BookController::class, 'index'])->name('books');

  Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
  Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');
  Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');

  Route::post('/books/store', [BookController::class, 'store'])->name('books.store');
  Route::post('/books/{id}/plagiarism', [BookController::class, 'savePlagiarism'])->name('books.plagiarism');

  Route::get('/books/{id}/status/{status}', [BookController::class, 'status'])->name('books.status');
  Route::delete('/books/{id}/delete', [BookController::class, 'destroy'])->name('books.destroy');

  Route::get('/plagiarism-tools', [PlagiarismController::class, 'index'])->name('plagiarism');

  Route::get('/board', [EditorialBoardController::class, 'index'])->name('board');
  Route::get('/board/create', [EditorialBoardController::class, 'create'])->name('board.create');
  Route::get('/board/{id}', [EditorialBoardController::class, 'show'])->name('board.show');
  Route::get('/board/{id}/edit', [EditorialBoardController::class, 'edit'])->name('board.edit');
  Route::post('/board/store', [EditorialBoardController::class, 'store'])->name('board.store');
  Route::get('/board/{id}/status/{status}', [EditorialBoardController::class, 'status'])->name('board.status');
  Route::delete('/board/{id}/delete', [EditorialBoardController::class, 'destroy'])->name('board.destroy');
});