<?php
use App\\Http\\Controllers\\AuthController;
use App\\Http\\Controllers\\BookmarkController;
use App\\Http\\Controllers\\SnippetController;
use App\\Http\\Controllers\\ProfileController;
use Illuminate\\Support\\Facades\\Route;

Route::get('/', [SnippetController::class, 'welcome'])->name('home');
Route::get('/snippets', [SnippetController::class, 'index'])->name('snippets.index');
Route::get('/snippets/{snippet:slug}', [SnippetController::class, 'show'])->name('snippets.show');
Route::middleware('guest')->group(function () {
 Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
 Route::post('/login', [AuthController::class, 'login'])->name('login.store');
 Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
 Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
 Route::get('/dashboard', [SnippetController::class, 'dashboard'])->name('dashboard');
 Route::resource('/my-snippets', SnippetController::class)->except(['index','show'])->parameters(['my-snippets'=>'snippet']);
 Route::post('/snippets/{snippet}/bookmark', [BookmarkController::class, 'toggle'])->name('snippets.bookmark');
 Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
 Route::get('/developers/{user:username}', [ProfileController::class, 'show'])->name('profiles.show');
 Route::get('/admin', [SnippetController::class, 'admin'])->name('admin.dashboard')->middleware('can:manage-codevault');
 Route::patch('/admin/snippets/{snippet}/visibility', [SnippetController::class, 'moderate'])->name('admin.snippets.moderate')->middleware('can:manage-codevault');
});
