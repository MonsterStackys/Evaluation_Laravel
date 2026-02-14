<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;

// --- PARTIE PUBLIQUE (Consultation) ---
Route::get('/', [ArticleController::class, 'publicIndex'])->name('home');
Route::get('/article/{id}', [ArticleController::class, 'show'])->name('blog.show');

// --- PARTIE ADMINISTRATION (Gestion) ---
// Articles
Route::get('/admin/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/admin/articles/create', [ArticleController::class, 'create'])->name('articles.create');
Route::post('/admin/articles', [ArticleController::class, 'store'])->name('articles.store');
Route::delete('/admin/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

// Catégories
Route::get('/admin/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('/admin/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');