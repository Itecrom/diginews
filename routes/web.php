<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\Admin\CommentApprovalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;


Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('articles', AdminArticleController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('ads', AdController::class);
    Route::resource('comments', CommentController::class)->only(['index', 'update', 'destroy']);
});


Route::resource('articles', ArticleController::class);
Route::resource('categories', CategoryController::class);
Route::resource('ads', AdController::class);

// Comments (public users)
Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');

// Admin comment moderation
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/comments', [CommentApprovalController::class, 'index'])->name('admin.comments.index');
    Route::post('/comments/{comment}/approve', [CommentApprovalController::class, 'approve'])->name('admin.comments.approve');
    Route::post('/comments/{comment}/reject', [CommentApprovalController::class, 'reject'])->name('admin.comments.reject');
});


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
