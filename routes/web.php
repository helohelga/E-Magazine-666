<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\IndexController::class, 'index'])->name('home');

Route::get('/index', [App\Http\Controllers\IndexController::class, 'index'])->name('index');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/category/{id_kategori?}', [App\Http\Controllers\CategoryController::class, 'index'])->name('category');

Route::get('/search', [App\Http\Controllers\CategoryController::class, 'search'])->name('search');

Route::get('/blog-details/{id_artikel}', [App\Http\Controllers\IndexController::class, 'show'])->name('blog-details');
Route::post('/article/{id_artikel}/like', [App\Http\Controllers\ArticleController::class, 'toggleLike'])->name('article.like');
Route::post('/article/{id_artikel}/comment', [App\Http\Controllers\ArticleController::class, 'storeComment'])->name('article.comment');

Route::get('/author-profile', function () {
    return view('author-profile');
})->name('author-profile');



// Auth Routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Categories
    Route::get('/categories', [App\Http\Controllers\AdminController::class, 'categories'])->name('categories');
    Route::get('/categories/create', [App\Http\Controllers\AdminController::class, 'createCategory'])->name('categories.create');
    Route::post('/categories', [App\Http\Controllers\AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{id}/edit', [App\Http\Controllers\AdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{id}', [App\Http\Controllers\AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [App\Http\Controllers\AdminController::class, 'destroyCategory'])->name('categories.destroy');
    
    // Articles
    Route::get('/articles', [App\Http\Controllers\AdminController::class, 'articles'])->name('articles');
    Route::get('/articles/{id}/verify', [App\Http\Controllers\AdminController::class, 'verifyArticle'])->name('articles.verify');
    Route::get('/articles/{id}/preview', [App\Http\Controllers\AdminController::class, 'previewArticle'])->name('articles.preview');
    Route::post('/articles/{id}/approve', [App\Http\Controllers\AdminController::class, 'approveArticle'])->name('articles.approve');
    Route::delete('/articles/{id}', [App\Http\Controllers\AdminController::class, 'destroyArticle'])->name('articles.destroy');
    
    // Users
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [App\Http\Controllers\AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [App\Http\Controllers\AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{id}/edit', [App\Http\Controllers\AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [App\Http\Controllers\AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [App\Http\Controllers\AdminController::class, 'destroyUser'])->name('users.destroy');
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/export-excel', [App\Http\Controllers\AdminController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('/reports/export-pdf', [App\Http\Controllers\AdminController::class, 'exportPDF'])->name('reports.export.pdf');
    
    // Search
    Route::get('/search', [App\Http\Controllers\AdminController::class, 'search'])->name('search');
});

// Guru Routes (Protected)
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\GuruController::class, 'dashboard'])->name('dashboard');
    
    // Articles
    Route::get('/articles', [App\Http\Controllers\GuruController::class, 'articles'])->name('articles');
    Route::get('/articles/create', [App\Http\Controllers\GuruController::class, 'createArticle'])->name('articles.create');
    Route::post('/articles', [App\Http\Controllers\GuruController::class, 'storeArticle'])->name('articles.store');
    Route::get('/articles/{id}/edit', [App\Http\Controllers\GuruController::class, 'editArticle'])->name('articles.edit');
    Route::put('/articles/{id}', [App\Http\Controllers\GuruController::class, 'updateArticle'])->name('articles.update');
    Route::delete('/articles/{id}', [App\Http\Controllers\GuruController::class, 'destroyArticle'])->name('articles.destroy');
    
    // Comments
    Route::get('/comments', [App\Http\Controllers\GuruController::class, 'comments'])->name('comments');
    Route::post('/comments/{id}/approve', [App\Http\Controllers\GuruController::class, 'approveComment'])->name('comments.approve');
    Route::delete('/comments/{id}', [App\Http\Controllers\GuruController::class, 'destroyComment'])->name('comments.destroy');
    
    // Article Verification
    Route::get('/verify-articles', [App\Http\Controllers\GuruController::class, 'verifyArticles'])->name('verify.articles');
    Route::get('/articles/{id}/preview', [App\Http\Controllers\GuruController::class, 'previewArticle'])->name('articles.preview');
    Route::post('/articles/{id}/approve', [App\Http\Controllers\GuruController::class, 'approveArticle'])->name('articles.approve');
    Route::post('/articles/{id}/reject', [App\Http\Controllers\GuruController::class, 'rejectArticle'])->name('articles.reject');
});

// Siswa Routes (Protected)
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\SiswaController::class, 'dashboard'])->name('dashboard');
    
    // Articles
    Route::get('/articles', [App\Http\Controllers\SiswaController::class, 'articles'])->name('articles');
    Route::get('/articles/create', [App\Http\Controllers\SiswaController::class, 'createArticle'])->name('articles.create');
    Route::post('/articles', [App\Http\Controllers\SiswaController::class, 'storeArticle'])->name('articles.store');
    Route::get('/articles/{id}/edit', [App\Http\Controllers\SiswaController::class, 'editArticle'])->name('articles.edit');
    Route::put('/articles/{id}', [App\Http\Controllers\SiswaController::class, 'updateArticle'])->name('articles.update');
    Route::delete('/articles/{id}', [App\Http\Controllers\SiswaController::class, 'destroyArticle'])->name('articles.destroy');
});
