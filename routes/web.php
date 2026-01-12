<?php

use App\Http\Controllers\LikesController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArticleController;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;


Route::get('/', function () {
    $articles = Article::where('en_ligne', true)->orderBy('nb_vues', 'desc')->take(3)->get();
    return view('static/welcome', compact('articles'));
})->name("accueil");

Route::get('/contact', function () {
    return view('static/contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('static/test-vite');
})->name("test-vite");

Route::get('/users/{id}', [UserController::class, 'show'])->name('user.show');

Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');

Route::middleware('auth')->group(function () {

    Route::get('/articles/create', [ArticleController::class, 'create'])
        ->name('articles.create');

    Route::post('/articles', [ArticleController::class, 'store'])
        ->name('articles.store');

    Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])
        ->name('articles.edit');

    Route::put('/articles/{id}', [ArticleController::class, 'update'])
        ->name('articles.update');

    Route::post('/likes/{id_article}/like/{nature}', [ArticleController::class, 'like'])->name('articles.like');

    Route::post('/articles/{article}/avis', [ArticleController::class, 'comment'])
        ->name('articles.comment');
});

Route::get('/articles/{id}', [ArticleController::class, 'show'])
    ->name('articles.show');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

Route::post('/articles/{id}/activate', [ArticleController::class, 'activate'])->name('articles.activate')->middleware('auth');


Route::get('/auteurs', [UserController::class, 'index'])->name('auteurs.index');

Route::post('/user/{userId}/suivre', [UserController::class, 'suivre'])->name('user.suivre');

Route::get('/profil/edit', [UserController::class, 'edit'])->name('profil.edit');

Route::put('/profil', [UserController::class, 'update'])->name('profil.update')->middleware('auth');

Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
