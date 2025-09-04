<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CommentApprovalController;
use App\Models\Article;
use App\Models\Category;

// ---------------------------
// Public Routes
// ---------------------------

// Homepage
Route::get('/', function () {
    $featured = Article::latest()->first();
    $trending = Article::latest()->take(5)->get();
    $latest = Article::latest()->skip(1)->take(6)->get();

    return view('welcome', compact('featured', 'trending', 'latest'));
})->name('home');

// Public articles, categories, ads
Route::resource('articles', ArticleController::class)
    ->only(['index', 'show'])
    ->names(['index' => 'articles.index', 'show' => 'articles.show']);

Route::resource('categories', CategoryController::class)
    ->only(['index', 'show'])
    ->names(['index' => 'categories.index', 'show' => 'categories.show']);

Route::resource('ads', AdController::class)
    ->only(['index', 'show'])
    ->names(['index' => 'ads.index', 'show' => 'ads.show']);

// Public comments (store only)
Route::post('/articles/{article}/comments', [CommentController::class, 'store'])
    ->name('comments.store');

// ---------------------------
// Authenticated Routes
// ---------------------------
Route::middleware(['auth'])->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard redirect based on role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    })->name('dashboard');

    // ---------------------------
    // Admin Routes
    // ---------------------------
    Route::prefix('admin')->group(function () {

        // Admin Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Admin CRUD
        Route::resource('users', AdminUserController::class, ['as' => 'admin']);
        Route::resource('articles', AdminArticleController::class, ['as' => 'admin']);
        Route::resource('categories', AdminCategoryController::class, ['as' => 'admin']);
        Route::resource('ads', AdController::class, ['as' => 'admin']);
        Route::resource('comments', CommentController::class, [
            'only' => ['index', 'update', 'destroy'],
            'as' => 'admin'
        ]);

        // Comment moderation
        Route::post('comments/{comment}/approve', [CommentApprovalController::class, 'approve'])
            ->name('admin.comments.approve');
        Route::post('comments/{comment}/reject', [CommentApprovalController::class, 'reject'])
            ->name('admin.comments.reject');
    });
});

// Auth routes (login, register, etc.)
require __DIR__ . '/auth.php';
